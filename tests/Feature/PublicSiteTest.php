<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\Vacancy;
use App\Models\WbsReport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    public function test_semua_halaman_artikel_dan_pengalihan_berfungsi(): void
    {
        $this->assertSame(37, Page::count());
        $this->assertSame(24, Post::count());

        foreach (Page::all() as $page) {
            $this->get($page->url)->assertOk()->assertSee($page->path === '/' ? $page->data['hero_title'] : $page->title);
        }
        foreach (Post::all() as $post) {
            $this->get($post->url)->assertOk()->assertSee($post->title);
        }
        foreach (Redirect::all() as $r) {
            $this->get('/'.$r->from)->assertStatus(301);
            if (! str_starts_with($r->to, '/documents/')) {
                $this->get($r->to)->assertOk();
            }
        }
        $this->get('/tidak-ada')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee('/layanan-pcs/jasa-angkutan-truk');
    }

    public function test_draf_dan_artikel_terjadwal_tidak_tampil(): void
    {
        $post = Post::first();
        $post->update(['published_at' => now()->addDay()]);
        $this->get($post->url)->assertNotFound();
        $this->get('/berita-petrokopindo')->assertDontSee($post->title);

        $page = Page::where('path', 'sejarah-pcs')->first();
        $page->update(['is_published' => false]);
        $this->get('/sejarah-pcs')->assertNotFound();
        $this->actingAs($this->user('editor'))->get('/sejarah-pcs')->assertOk();
    }

    public function test_formulir_penawaran(): void
    {
        $data = ['name' => 'Budi', 'company' => 'PT Contoh', 'phone' => '0812 3456 7890', 'service' => 'Sewa Forklift 5 Ton', 'location' => 'Gresik', 'message' => 'Bongkar palet'];
        $this->from('/minta-penawaran')->post('/minta-penawaran', $data)->assertRedirect()->assertSessionHas('sent');
        $this->assertDatabaseHas('inquiries', ['kind' => 'penawaran', 'name' => 'Budi']);

        $this->post('/minta-penawaran', ['website' => 'http://spam'] + $data)->assertSessionHas('sent');
        $this->assertSame(1, Inquiry::count());

        $this->post('/minta-penawaran', [])->assertSessionHasErrors(['name', 'phone', 'service']);
    }

    public function test_pencarian_menampilkan_kata_kunci_dengan_aman(): void
    {
        $this->get('/cari?q=forklift')->assertOk()->assertSee('Sewa Forklift 3 Ton');
        $this->get('/cari?q='.urlencode('"><script>alert(1)</script>'))->assertOk()->assertDontSee('<script>alert(1)', false);
        $this->get('/berita-petrokopindo?q='.urlencode('<script>alert(1)</script>'))->assertOk()->assertDontSee('<script>alert(1)', false);
    }

    public function test_lamaran_hanya_untuk_lowongan_terbuka_dan_cv_tersimpan_privat(): void
    {
        Storage::fake('local');
        $vacancy = Vacancy::create(['title' => 'Operator Forklift', 'slug' => 'operator-forklift', 'body' => '<p>SIO</p>', 'is_published' => true, 'deadline' => today()]);
        $data = ['name' => 'Sari', 'email' => 'sari@example.test', 'phone' => '081234567890'];

        $this->get('/karir')->assertSee('Operator Forklift');
        $this->post($vacancy->url, $data + ['cv' => UploadedFile::fake()->create('cv.exe', 10)])->assertSessionHasErrors('cv');
        $this->post($vacancy->url, $data + ['cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf')])->assertSessionHas('sent');
        $this->assertCount(1, Storage::disk('local')->files('cv'));

        $vacancy->update(['deadline' => today()->subDay()]);
        $this->get($vacancy->url)->assertNotFound();
    }

    public function test_laporan_pelanggaran_terenkripsi_dan_bisa_dilacak(): void
    {
        Storage::fake('local');
        $this->post('/pelaporan-pelanggaran', [
            'category' => 'Kecurangan (fraud)', 'what' => 'Isi rahasia', 'who' => 'Seseorang', 'when' => 'Kemarin', 'where' => 'Gudang', 'how' => 'Kronologi',
            'files' => [UploadedFile::fake()->create('nama-pelapor.pdf', 10, 'application/pdf')],
        ])->assertSessionHasNoErrors()->assertSessionHas('wbs_code');
        $code = session('wbs_code');

        $row = DB::table('wbs_reports')->first();
        $this->assertStringNotContainsString('Isi rahasia', $row->what);
        $this->assertStringNotContainsString('nama-pelapor', $row->files);
        $this->assertStringNotContainsString(str_replace('-', '', $code), json_encode($row));

        WbsReport::first()->update(['status' => 'investigasi', 'response' => 'Sedang kami periksa']);
        $this->post('/pelaporan-pelanggaran/lacak', ['code' => strtolower($code)])->assertSessionHas('wbs_track', fn ($t) => $t['status'] === 'Investigasi' && $t['response'] === 'Sedang kami periksa');
        $this->post('/pelaporan-pelanggaran/lacak', ['code' => 'SALAH'])->assertSessionHas('wbs_track', false);
    }

    public function test_formulir_dibatasi_jumlah_kirimannya(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/hubungi-pcs', []);
        }
        $this->post('/hubungi-pcs', [])->assertStatus(429);
    }

    public function test_data_terstruktur_untuk_google_valid(): void
    {
        foreach (['/', '/profil-pcs', '/katalog-sewa-alat-berat', Post::first()->url] as $url) {
            preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $this->get($url)->getContent(), $m);
            $this->assertNotEmpty($m[1], $url);
            foreach ($m[1] as $json) {
                $this->assertSame('https://schema.org', json_decode($json, true)['@context'] ?? null, $url);
            }
        }
    }
}
