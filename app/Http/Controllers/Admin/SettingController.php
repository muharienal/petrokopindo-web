<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Field;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    /** @return array<string, array<int, Field>> */
    public static function groups(): array
    {
        return [
            'Identitas' => [
                Field::make('text', 'site_name', 'Nama perusahaan')->required(),
                Field::make('text', 'tagline', 'Tagline'),
                Field::make('image', 'logo', 'Logo (latar terang)')->required(),
                Field::make('image', 'logo_light', 'Logo (latar gelap)')->required(),
                Field::make('image', 'header_image', 'Foto judul bawaan')->help('Dipakai halaman yang tidak punya gambar judul sendiri, termasuk artikel.'),
                Field::make('image', 'footer_image', 'Foto latar footer'),
                Field::make('image', 'og_image', 'Gambar saat tautan dibagikan'),
                Field::make('textarea', 'footer_text', 'Teks footer'),
            ],
            'Kontak' => [
                Field::make('textarea', 'address', 'Alamat')->required(),
                Field::make('text', 'phone', 'Telepon')->required(),
                Field::make('text', 'fax', 'Faksimili'),
                Field::make('email', 'email', 'Email')->required(),
                Field::make('repeater', 'whatsapp', 'Kontak WhatsApp')->help('Tidak tampil di halaman. Asisten PCS memberikannya saat pengunjung membutuhkan. Isi Bidang supaya kontak hanya muncul untuk topik itu, misalnya: bengkel, servis. Kosongkan untuk kontak umum.')->children([Field::make('text', 'name', 'Nama'), Field::make('text', 'number', 'Nomor'), Field::make('text', 'role', 'Bagian'), Field::make('text', 'topics', 'Bidang (kata kunci)')]),
                Field::make('repeater', 'hours', 'Jam operasional')->help('Kosongkan kalau tidak ingin ditampilkan.')->children([Field::make('text', 'day', 'Hari'), Field::make('text', 'time', 'Jam')]),
                Field::make('textarea', 'map_embed', 'URL sematan Google Maps')->rules('regex:~^https://www\.google\.com/maps/embed~'),
                Field::make('url', 'map_link', 'Tautan Google Maps'),
            ],
            'Media sosial' => [
                Field::make('url', 'instagram', 'Instagram'),
                Field::make('url', 'youtube', 'YouTube'),
                Field::make('url', 'facebook', 'Facebook'),
                Field::make('url', 'linkedin', 'LinkedIn'),
            ],
            'Ajakan standar' => [
                Field::make('text', 'cta_title', 'Judul'),
                Field::make('textarea', 'cta_text', 'Teks'),
            ],
            'Pengumuman' => [
                Field::make('toggle', 'announcement_on', 'Tampilkan pita pengumuman di atas situs'),
                Field::make('text', 'announcement_text', 'Teks'),
                Field::make('url', 'announcement_url', 'Tautan'),
            ],
            'Notifikasi & pelacakan' => [
                Field::make('email', 'notify_wbs', 'Email pemberitahuan laporan WBS')->help('Email hanya berisi pemberitahuan ada laporan baru, tanpa isinya.'),
                Field::make('text', 'ga_id', 'ID Google Analytics')->help('Contoh: G-XXXXXXXXXX')->rules('regex:/^G-[A-Z0-9]+$/'),
                Field::make('text', 'google_verification', 'Kode verifikasi Google Search Console')->rules('regex:/^[\w-]+$/'),
            ],
        ];
    }

    public function edit()
    {
        return view('admin.settings', ['groups' => self::groups(), 'values' => Setting::cached()]);
    }

    public function update(Request $request)
    {
        $fields = collect(self::groups())->flatten();
        $data = $request->validate(
            $fields->mapWithKeys(fn ($f) => [$f->name => $f->validation()])->all(),
            ['regex' => 'Format :attribute tidak sesuai.'],
            $fields->mapWithKeys(fn ($f) => [$f->name => Str::lower($f->label)])->all()
        );

        Setting::put($fields->mapWithKeys(fn ($f) => [$f->name => $f->normalize($data[$f->name] ?? null)])->all());

        return back()->with('ok', 'Pengaturan disimpan.');
    }
}
