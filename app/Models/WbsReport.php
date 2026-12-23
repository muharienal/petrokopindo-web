<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Laporan pelanggaran. Isi laporan dan identitas pelapor dienkripsi dengan APP_KEY,
 * sehingga tidak terbaca langsung dari database.
 */
class WbsReport extends Model
{
    public const STATUSES = ['diterima' => 'Diterima', 'ditelaah' => 'Sedang ditelaah', 'investigasi' => 'Investigasi', 'selesai' => 'Selesai', 'ditutup' => 'Ditutup'];

    public const CATEGORIES = [
        'Korupsi, kolusi, dan nepotisme (KKN)', 'Suap dan gratifikasi', 'Penyalahgunaan wewenang atau jabatan',
        'Kecurangan (fraud)', 'Penggelapan atau penyalahgunaan aset', 'Benturan kepentingan', 'Pelanggaran peraturan perusahaan',
        'Pelanggaran kode etik', 'Pelanggaran K3, keamanan, atau lingkungan', 'Pemalsuan dokumen atau data',
        'Pelecehan, intimidasi, atau diskriminasi', 'Pelanggaran hukum lainnya',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'what' => 'encrypted', 'who' => 'encrypted', 'when' => 'encrypted', 'where' => 'encrypted',
        'why' => 'encrypted', 'how' => 'encrypted', 'reporter' => 'encrypted', 'contact' => 'encrypted',
        'response' => 'encrypted', 'notes' => 'encrypted', 'files' => 'array',
    ];

    /** Kode lacak acak, tanpa huruf/angka yang mudah tertukar. */
    public static function newCode(): string
    {
        $alphabet = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < 16; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return implode('-', str_split($code, 4));
    }

    public static function hashCode(string $code): string
    {
        return hash('sha256', preg_replace('/[^A-Z0-9]/', '', Str::upper($code)));
    }
}
