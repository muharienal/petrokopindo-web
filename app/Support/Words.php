<?php

namespace App\Support;

/** Memecah kalimat menjadi kata dasar sederhana, supaya "menyewa", "sewa", dan "persewaan" dianggap sama. */
class Words
{
    private const STOP = ['yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'dengan', 'atau', 'ini', 'itu', 'apa', 'apakah', 'adalah', 'saya', 'aku', 'kami', 'kita', 'anda', 'kamu', 'mau', 'ingin', 'bisa', 'dapat', 'boleh', 'tolong', 'mohon', 'dong', 'sih', 'ya', 'yah', 'nih', 'deh', 'kah', 'pada', 'dalam', 'oleh', 'juga', 'akan', 'sudah', 'telah', 'ada', 'tidak', 'bagaimana', 'gimana', 'kalau', 'jika', 'agar', 'supaya', 'karena', 'sebagai', 'para', 'secara', 'lebih', 'the', 'a', 'of', 'is', 'pcs', 'petrokopindo', 'pt', 'punya', 'tentang', 'info', 'informasi', 'min', 'gan', 'pak', 'bu', 'kak', 'halo', 'nya', 'aja', 'saja', 'yg', 'dgn', 'utk', 'hal', 'tersebut', 'setiap', 'serta', 'mana', 'seperti', 'perlu', 'butuh', 'berapa', 'siapa', 'kapan', 'jumlah', 'total', 'banyak', 'jelaskan', 'sebutkan', 'tanya', 'bertanya'];

    /** Ejaan dan istilah lain yang maksudnya sama. */
    private const SAME = [
        'eskavator' => 'excavator', 'ekskavator' => 'excavator', 'exavator' => 'excavator', 'escavator' => 'excavator', 'beko' => 'excavator', 'bego' => 'excavator', 'backhoe' => 'excavator',
        'folklift' => 'forklift', 'forklip' => 'forklift', 'porklift' => 'forklift', 'forklif' => 'forklift',
        'truck' => 'truk', 'trucking' => 'truk', 'warehouse' => 'gudang', 'mbu' => 'bagging', 'kantong' => 'bagging', 'pengantongan' => 'bagging', 'karung' => 'bagging',
        'tarif' => 'harga', 'biaya' => 'harga', 'ongkos' => 'harga', 'price' => 'harga', 'pricelist' => 'harga', 'rate' => 'harga', 'cost' => 'harga', 'budget' => 'harga', 'rental' => 'sewa', 'rent' => 'sewa', 'nyewa' => 'sewa',
        'alamat' => 'lokasi', 'dimana' => 'lokasi', 'letak' => 'lokasi', 'address' => 'lokasi', 'location' => 'lokasi', 'cabang' => 'lokasi',
        'loker' => 'lowongan', 'karir' => 'lowongan', 'karier' => 'lowongan', 'rekrutmen' => 'lowongan', 'vacancy' => 'lowongan', 'lamaran' => 'lamar', 'melamar' => 'lamar',
        'whatsapp' => 'wa', 'whatsap' => 'wa', 'telpon' => 'telepon', 'telp' => 'telepon', 'phone' => 'telepon', 'telephone' => 'telepon', 'kontak' => 'hubung', 'contact' => 'hubung', 'menghubungi' => 'hubung', 'hubungi' => 'hubung', 'nomer' => 'nomor', 'no' => 'nomor',
        'bengkel' => 'bengkel', 'perbengkelan' => 'bengkel', 'service' => 'servis', 'otomotif' => 'bengkel', 'reparasi' => 'servis',
        'penghargaan' => 'award', 'prestasi' => 'award', 'juara' => 'award', 'pegawai' => 'karyawan', 'staf' => 'karyawan',
        'direktur' => 'direksi', 'dirut' => 'direksi', 'pimpinan' => 'direksi', 'bos' => 'direksi', 'ceo' => 'direksi',
        'wbs' => 'lapor', 'whistleblowing' => 'lapor', 'pengaduan' => 'lapor', 'melaporkan' => 'lapor', 'laporan' => 'lapor', 'pelaporan' => 'lapor',
        'sertifikasi' => 'sertifikat', 'certificate' => 'sertifikat', 'compro' => 'profile', 'profil' => 'profile', 'safety' => 'k3', 'keselamatan' => 'k3',
        'customer' => 'klien', 'pelanggan' => 'klien', 'client' => 'klien', 'mitra' => 'klien', 'quotation' => 'tawar', 'quote' => 'tawar', 'penawaran' => 'tawar', 'berdiri' => 'sejarah', 'didirikan' => 'sejarah',
        'mengangkut' => 'angkut', 'angkutan' => 'angkut', 'pengangkutan' => 'angkut', 'kirim' => 'kirim', 'pengiriman' => 'kirim', 'ekspedisi' => 'angkut',
    ];

    /** @return array<int, string> */
    public static function split(string $text): array
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/\bdi\s?mana\b/u', 'lokasi', $text);
        $text = preg_replace('/(\d)[.,](\d)/u', '$1_$2', $text);
        preg_match_all('/[\p{L}\p{N}_]+/u', str_replace('m³', 'm3', $text), $m);

        $out = [];
        foreach ($m[0] as $word) {
            if (in_array($word, self::STOP, true) || (mb_strlen($word) < 2 && ! ctype_digit($word))) {
                continue;
            }
            $out[] = self::SAME[$word] ?? self::stem($word);
        }

        return $out;
    }

    public static function stem(string $word): string
    {
        if (strlen($word) < 6 || preg_match('/\d/', $word)) {
            return $word;
        }
        $cut = preg_replace('/(nya|kah|lah)$/', '', $word);
        $cut = self::shorten($cut, '/(kan|an|i)$/', '');
        $cut = self::shorten($cut, '/^(meny|peny)/', 's');
        $cut = self::shorten($cut, '/^(meng|peng|mem|pem|men|pen|ber|ter|per|di|me|pe)/', '');

        return self::SAME[$cut] ?? $cut;
    }

    private static function shorten(string $word, string $pattern, string $with): string
    {
        $cut = preg_replace($pattern, $with, $word);

        return strlen($cut) >= 4 ? $cut : $word;
    }
}
