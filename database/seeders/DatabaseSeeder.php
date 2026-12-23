<?php

namespace Database\Seeders;

use App\Models\AssistantTopic;
use App\Models\Category;
use App\Models\Client;
use App\Models\Document;
use App\Models\Media;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\Setting;
use App\Models\Translation;
use App\Support\Tr;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Mengisi website dengan konten yang dipindahkan dari petrokopindo.com (WordPress). */
class DatabaseSeeder extends Seeder
{
    public const WORKSHOP = ['name' => 'Halo Bengkel PCS', 'number' => '08113142422', 'role' => 'Bengkel, bisa dihubungi kapan saja', 'topics' => 'bengkel, servis, mogok, darurat'];

    public function run(): void
    {
        $this->media();

        foreach ($this->json('pages') as $page) {
            Page::create($page);
        }

        $categories = collect(['berita' => 'Berita', 'informasi' => 'Informasi', 'komersial' => 'Komersial'])
            ->map(fn ($name, $slug) => Category::create(compact('name', 'slug'))->id);

        foreach ($this->json('posts') as $post) {
            $slugs = $post['categories'];
            unset($post['categories']);
            Post::create($post + ['is_published' => true])->categories()->sync($categories->only($slugs)->values());
        }

        foreach ($this->json('clients') as $i => $client) {
            Client::create($client + ['sort' => $i + 1]);
        }

        $this->assistant();
        $this->translations();
        $this->documents();
        $this->menu();
        $this->redirects();
        $this->settings();
    }

    public function json(string $name): array
    {
        return json_decode(file_get_contents(__DIR__."/data/$name.json"), true, flags: JSON_THROW_ON_ERROR);
    }

    public function media(): void
    {
        foreach ([...glob(public_path('media/*.webp')), ...glob(public_path('media/*.jpg'))] as $file) {
            [$width, $height] = getimagesize($file);
            Media::firstOrCreate(['path' => basename($file)], [
                'alt' => Str::headline(preg_replace('/-?petrokopindo.*$/', '', pathinfo($file, PATHINFO_FILENAME))) ?: 'PCS',
                'width' => $width, 'height' => $height, 'size' => filesize($file),
            ]);
        }
    }

    /** Terjemahan yang sudah diisi lewat CMS tidak ditimpa. */
    public function translations(): void
    {
        $have = Translation::get()->keyBy('fingerprint');
        foreach ($this->json('translations') as $row) {
            $old = $have[Translation::fingerprint($row['source'])] ?? null;
            if (! $old) {
                Translation::withoutEvents(fn () => Translation::create($row + ['fingerprint' => Translation::fingerprint($row['source'])]));
            } elseif (blank($old->en) || blank($old->zh)) {
                Translation::withoutEvents(fn () => $old->update(['en' => $old->en ?: $row['en'], 'zh' => $old->zh ?: $row['zh']]));
            }
        }
        Tr::forget();
    }

    public function assistant(): void
    {
        foreach ($this->json('assistant') as $topic) {
            AssistantTopic::updateOrCreate(['title' => $topic['title']], $topic);
        }
    }

    private function documents(): void
    {
        $rows = [
            ['Company Profile PCS 2026', 'Gambaran umum perusahaan dan layanan, untuk calon pelanggan dan mitra bisnis.', 'Dokumen', 'Company-Profile-PCS-2026.pdf', 'pcs-building-solusi-sarana-logistik-petrokopindo.webp'],
            ['Panduan penggunaan logo PCS', 'Aturan pemakaian logo resmi PCS untuk materi cetak, media, dan dokumen kerja sama.', 'Dokumen', 'MANUAL-BOOK-PCS.pdf', 'logo-pcs.webp'],
            ['ISO 9001:2015', 'Sistem manajemen mutu, sertifikat FS 755915.', 'Sertifikat', 'Sertifikat-ISO-9001-PCS.pdf', 'iso-9001-2015-petrokopindo-2.webp'],
            ['ISO 14001:2015', 'Sistem manajemen lingkungan, sertifikat EMS 755917.', 'Sertifikat', 'Sertifikat-ISO-14001-PCS.pdf', 'iso-14001-2015-petrokopindo.webp'],
            ['ISO 45001:2018', 'Sistem manajemen keselamatan dan kesehatan kerja, sertifikat OHS 755918.', 'Sertifikat', 'Sertifikat-ISO-45001.pdf', 'iso-45001-2018-petrokopindo.webp'],
        ];
        foreach ($rows as $i => [$title, $description, $category, $file, $image]) {
            Document::create(compact('title', 'description', 'category', 'file', 'image') + ['sort' => $i + 1]);
        }
    }

    private function menu(): void
    {
        $tree = [
            ['Layanan', '/layanan-pcs', [
                ['Persewaan alat berat', '/layanan-pcs/persewaan-alat-berat', 'Forklift, wheel loader, excavator'],
                ['Angkutan truk', '/layanan-pcs/jasa-angkutan-truk', 'Tronton, trailer, dump truck'],
                ['Pergudangan & MBU', '/layanan-pcs/pergudangan-dan-mobile-bagging-unit', 'Gudang di empat kota dan pengantongan'],
                ['Proyek & angkutan limbah B3', '/layanan-pcs/proyek-dan-angkutan-limbah-b3', 'Berizin dan berorientasi K3L'],
                ['Perdagangan umum', '/layanan-pcs/jasa-perdagangan-umum', 'Barang dan jasa industri'],
                ['Perbengkelan otomotif', '/layanan-pcs/perbengkelan-otomotif', 'Servis armada, darurat 24/7'],
                ['Katalog alat berat', '/katalog-sewa-alat-berat', 'Bandingkan kapasitas unit'],
            ]],
            ['Solusi industri', '/solusi-industri', [
                ['Material handling & mobilisasi', '/material-handling', null],
                ['Pergudangan & distribusi', '/pergudangan-distribusi', null],
                ['Transportasi industri', '/transportasi-industri', null],
                ['Dukungan proyek & operasional', '/proyek-operasional', null],
                ['Pengelolaan limbah B3', '/pengelolaan-limbah-b3', null],
            ]],
            ['Perusahaan', '/profil-pcs', [
                ['Profil PCS', '/profil-pcs', 'Direksi, kapabilitas, penghargaan'],
                ['Sejarah', '/sejarah-pcs', 'Perjalanan sejak 1990'],
                ['Visi, misi & nilai', '/visi-misi-pcs', null],
                ['Legalitas', '/legalitas-pcs', 'Izin dan keanggotaan'],
                ['Sertifikat ISO', '/sertifikat-iso', 'Mutu, lingkungan, K3'],
                ['K3', '/keselamatan-dan-kesehatan-kerja-k3', 'Keselamatan dan kesehatan kerja'],
                ['Pelaporan pelanggaran', '/pelaporan-pelanggaran', 'Whistleblowing system'],
                ['Pusat dokumen', '/pusat-dokumen-digital', 'Company profile dan logo'],
            ]],
            ['Berita', '/berita-petrokopindo', []],
            ['Karier', '/karir', []],
            ['Kontak', '/hubungi-pcs', []],
        ];
        foreach ($tree as $i => [$label, $url, $children]) {
            $parent = MenuItem::create(compact('label', 'url') + ['sort' => $i + 1]);
            foreach ($children as $j => [$childLabel, $childUrl, $description]) {
                MenuItem::create(['parent_id' => $parent->id, 'label' => $childLabel, 'url' => $childUrl, 'description' => $description, 'sort' => $j + 1]);
            }
        }
    }

    /** Alamat lama yang masih tercatat di Google atau dipakai di artikel lama. */
    private function redirects(): void
    {
        $services = [
            'persewaan-alat-berat' => 'persewaan-alat-berat',
            'jasa-angkutan-truk' => 'jasa-angkutan-truk', 'angkutan-truk' => 'jasa-angkutan-truk',
            'pergudangan-dan-mobile-bagging-unit' => 'pergudangan-dan-mobile-bagging-unit', 'pergudangan-mobile-bagging-unit' => 'pergudangan-dan-mobile-bagging-unit',
            'proyek-dan-angkutan-limbah-b3' => 'proyek-dan-angkutan-limbah-b3', 'angkutan-spesialis' => 'proyek-dan-angkutan-limbah-b3',
            'jasa-perdagangan-umum' => 'jasa-perdagangan-umum', 'perdagangan-umum' => 'jasa-perdagangan-umum',
            'perbengkelan-otomotif' => 'perbengkelan-otomotif',
        ];
        $units = ['forklift-3-ton', 'forklift-5-ton', 'forklift-7-ton', 'forklift-10-ton', 'forklift-15-ton', 'wheel-loader-17', 'wheel-loader-30', 'excavator-pc-75', 'excavator-pc-200'];

        $map = [
            'hubungi-kami' => '/hubungi-pcs', 'berita-pcs' => '/berita-petrokopindo', 'about.html' => '/profil-pcs',
            'persewaan-alat-berat' => '/layanan-pcs/persewaan-alat-berat', 'bulldozer-d-65' => '/katalog-sewa-alat-berat',
            'layanan-pcs/angkutan-truk' => '/layanan-pcs/jasa-angkutan-truk', 'layanan-pcs/perdagangan-umum' => '/layanan-pcs/jasa-perdagangan-umum',
            '2022/08/bisnis-end-to-end-petrokopindo-cipta-selaras' => '/layanan-pcs', 'tag/petrokopindo-cipta-selaras' => '/berita-petrokopindo',
            'tag/solusi-sarana-logistik' => '/berita-petrokopindo', 'category/berita' => '/berita-petrokopindo?kategori=berita',
            'category/informasi' => '/berita-petrokopindo?kategori=informasi', 'category/berita-komersial-petrokopindo' => '/berita-petrokopindo?kategori=komersial',
            '2026/07/mobile-bagging-unit-petrokopindo-solusi-pengemasan-produk-curah-yang-fleksibel-dan-efisien' => '/mobile-bagging-unit-petrokopindo-solusi-pengemasan-produk-curah-yang-fleksibel-dan-efisien',
            'wp-content/uploads/2026/11/Company-Profile-PCS-2026.pdf' => '/documents/Company-Profile-PCS-2026.pdf',
            'wp-content/uploads/2026/11/MANUAL-BOOK-PCS.pdf' => '/documents/MANUAL-BOOK-PCS.pdf',
            'wp-content/uploads/2026/06/Sertifikat-ISO-9001-PCS.pdf' => '/documents/Sertifikat-ISO-9001-PCS.pdf',
            'wp-content/uploads/2026/06/Sertifikat-ISO-14001-PCS.pdf' => '/documents/Sertifikat-ISO-14001-PCS.pdf',
            'wp-content/uploads/2026/06/Sertifikat-ISO-45001.pdf' => '/documents/Sertifikat-ISO-45001.pdf',
        ];
        foreach (['bisnis', 'bisnis-pcs', 'bisnis-petrokopindo'] as $old) {
            $map[$old] = '/layanan-pcs';
            foreach ($services as $from => $to) {
                $map["$old/$from"] = "/layanan-pcs/$to";
            }
            foreach ($units as $unit) {
                $map["$old/persewaan-alat-berat/$unit"] = $map["$old/persewaan-alat-berat/sewa-$unit"] = "/layanan-pcs/persewaan-alat-berat/sewa-$unit";
            }
        }
        foreach ($map as $from => $to) {
            Redirect::create(compact('from', 'to'));
        }
    }

    private function settings(): void
    {
        Setting::put([
            'site_name' => 'PT Petrokopindo Cipta Selaras',
            'tagline' => 'Solusi Sarana Logistik',
            'logo' => 'logo-pcs.webp',
            'logo_light' => 'logo-pcs-putih.webp',
            'header_image' => 'header-page-petrokopindo-solusi-sarana-logistik-1.webp',
            'footer_image' => 'footer-bg2.webp',
            'og_image' => 'og-petrokopindo.jpg',
            'footer_text' => 'Penyedia solusi sarana logistik industri di Gresik, Jawa Timur, sejak 1990.',
            'address' => 'Jl. Raya Roomo No. 242, Maduran, Roomo, Kec. Manyar, Kabupaten Gresik, Jawa Timur 61151',
            'phone' => '(031) 3984194',
            'fax' => '(031) 3984195',
            'email' => 'info@petrokopindo.com',
            'whatsapp' => [
                ['name' => 'Reza', 'number' => '082143219864', 'role' => 'Layanan & penawaran'],
                ['name' => 'Firman', 'number' => '085790268660', 'role' => 'Layanan & penawaran'],
                self::WORKSHOP,
            ],
            'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.8490988387907!2d112.62650141462373!3d-7.143442172055946!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd8015f2392daad%3A0xf53115b61b1c04c5!2sPCS%20Building!5e0!3m2!1sid!2sid!4v1640155223326!5m2!1sid!2sid',
            'map_link' => 'https://www.google.com/maps/search/?api=1&query=PCS+Building+Roomo+Manyar+Gresik',
            'instagram' => 'https://www.instagram.com/petrokopindo_official',
            'youtube' => 'https://www.youtube.com/@petrokopindo',
            'cta_title' => 'Ceritakan kebutuhan operasional Anda',
            'cta_text' => 'Sebutkan jenis pekerjaan, lokasi, dan jadwalnya. Tim PCS membantu menentukan alat, armada, atau gudang yang tepat.',
            'announcement_on' => false,
        ]);
    }
}
