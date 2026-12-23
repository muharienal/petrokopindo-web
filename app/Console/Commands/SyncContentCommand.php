<?php

namespace App\Console\Commands;

use App\Models\AssistantTopic;
use App\Models\Document;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Command;

class SyncContentCommand extends Command
{
    protected $signature = 'app:sync-content {--force : Tanpa konfirmasi}';

    protected $description = 'Menerapkan isi dan gambar halaman terbaru dari kode ke database';

    public function handle(DatabaseSeeder $seeder): int
    {
        $this->warn('Isi semua halaman, layanan, solusi, dan katalog akan diganti versi terbaru dari kode.');
        $this->line('Akun, artikel, pesan masuk, lamaran, laporan WBS, dan pengaturan kontak tidak berubah.');
        if (! $this->option('force') && ! $this->confirm('Lanjutkan?', true)) {
            return self::FAILURE;
        }

        $seeder->media();
        $pages = $seeder->json('pages');
        foreach ($pages as $page) {
            // Kolom yang tidak ada di data baru dikosongkan supaya gambar lama tidak tertinggal.
            Page::updateOrCreate(['path' => $page['path']], $page + ['template' => null, 'icon' => null, 'hero_image' => null, 'card_image' => null, 'data' => null, 'cta' => null]);
        }

        $images = [];
        foreach (['header_image' => 'header-page-petrokopindo-solusi-sarana-logistik-1.webp', 'footer_image' => 'footer-bg2.webp'] as $key => $file) {
            if (! setting($key)) {
                $images[$key] = $file;
            }
        }
        Setting::put($images);

        $seeder->translations();
        // Jawaban yang sudah ditulis di CMS tidak ditimpa
        if (AssistantTopic::doesntExist()) {
            $seeder->assistant();
        }
        // Nama lama asisten di jawaban yang sudah tersimpan
        foreach (AssistantTopic::where('answer', 'like', '%Asisten PCS%')->orWhere('title', 'Tentang asisten')->get() as $topic) {
            $topic->update(['title' => str_replace('asisten', 'HaloPCS', $topic->title), 'answer' => str_replace('Asisten PCS', 'HaloPCS', $topic->answer)]);
        }
        $contacts = setting('whatsapp') ?: [];
        if (! collect($contacts)->contains(fn ($c) => filled($c['topics'] ?? null))) {
            Setting::put(['whatsapp' => [...$contacts, DatabaseSeeder::WORKSHOP]]);
        }
        // Nomor pribadi di artikel lama dikeluarkan
        $posts = collect($seeder->json('posts'))->keyBy('slug');
        foreach (Post::where('body', 'like', '%wa.me%')->get() as $post) {
            if ($posts->has($post->slug)) {
                $post->update(['body' => $posts[$post->slug]['body']]);
            }
        }

        $this->call('app:thumbs');
        $this->info(count($pages).' halaman diperbarui. '.Media::count().' gambar dan '.Document::count().' dokumen tersedia.');

        return self::SUCCESS;
    }
}
