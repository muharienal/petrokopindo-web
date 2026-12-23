<?php

namespace Tests\Feature;

use App\Models\AssistantQuestion;
use App\Models\Page;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\Vacancy;
use App\Models\WbsReport;
use Illuminate\Support\Facades\DB;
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

    public function test_tidak_ada_formulir_dan_nomor_kontak_di_halaman_publik(): void
    {
        Vacancy::create(['title' => 'Operator Forklift', 'slug' => 'operator-forklift', 'body' => '<p>SIO</p>', 'is_published' => true]);
        $urls = Page::all()->pluck('url')->concat(Post::all()->pluck('url'))->push('/karir/operator-forklift');
        $numbers = collect(setting('whatsapp'))->pluck('number')->map(fn ($n) => substr($n, 1));

        foreach ($urls as $url) {
            $html = preg_replace('~<noscript>.*?</noscript>~s', '', $this->get($url)->assertOk()->getContent());
            $this->assertStringNotContainsString('<form', $html, $url);
            $this->assertDoesNotMatchRegularExpression('~wa\.me/\d~', $html, $url);
            $this->assertDoesNotMatchRegularExpression('~\bReza\b|\bFirman\b|href="(?:tel|mailto):~', $html, $url);
            foreach ($numbers as $number) {
                $this->assertStringNotContainsString($number, preg_replace('/[\s-]/', '', $html), $url);
            }
        }
    }

    public function test_alamat_formulir_lama_membuka_asisten(): void
    {
        $this->get('/minta-penawaran?layanan=Sewa%20Forklift%205%20Ton')->assertRedirect('/hubungi-pcs?tanya=Minta%20penawaran%20Sewa%20Forklift%205%20Ton');
        $this->get('/cari?q=forklift')->assertRedirect('/hubungi-pcs?tanya=forklift');
        $this->post('/hubungi-pcs', [])->assertStatus(405);
    }

    private function ask(string $question, ?string $context = null): array
    {
        return $this->postJson('/asisten', compact('question', 'context'))->assertOk()->json();
    }

    public function test_asisten_menjawab_dari_isi_website(): void
    {
        $this->assertStringContainsString('Waluyo Sirdjo', $this->ask('siapa direktur utama')['text']);
        $this->assertStringContainsString('8120010060792', $this->ask('NIB perusahaan')['text']);
        $this->assertStringContainsString('18 April 1990', $this->ask('kapan pcs berdiri?')['text']);
        $this->assertStringContainsString('22.000 ton', $this->ask('gudang lampung')['text']);
        $this->assertSame('/layanan-pcs/persewaan-alat-berat/sewa-forklift-3-ton', $this->ask('folklift 3 ton')['links'][0]['url']);

        // Isi yang baru diubah di CMS langsung dipakai
        Page::where('path', 'sejarah-pcs')->first()->update(['sections' => [['type' => 'faq', 'items' => [['q' => 'Apa warna seragam zamrud?', 'a' => '<p>Hijau zamrud.</p>']]]]]);
        $this->assertSame('Hijau zamrud.', $this->ask('warna seragam zamrud')['text']);
    }

    public function test_asisten_memilih_forklift_dengan_beban_aman(): void
    {
        $this->assertSame('Sewa Forklift 5 Ton', $this->ask('muatan 4 ton pakai forklift apa')['context']);
        $this->assertSame('Sewa Forklift 7 Ton', $this->ask('beban saya 5 ton cocoknya apa')['context']);
        $this->assertStringContainsString('melebihi', $this->ask('beban 13 ton bisa?')['text']);
        $this->assertStringContainsString('Minimal sewa', $this->ask('ketentuannya apa', 'Sewa Forklift 5 Ton')['text']);
        $this->assertStringContainsString('Waluyo', $this->ask('siapa direksi PCS', 'Sewa Forklift 5 Ton')['text']);
    }

    public function test_kontak_hanya_muncul_sesuai_kebutuhan(): void
    {
        $this->assertSame([], $this->ask('layanan apa saja')['contacts']);
        $this->assertSame(['Reza', 'Firman'], array_column($this->ask('bicara dengan tim PCS')['contacts'], 'name'));
        $this->assertSame(['Halo Bengkel PCS'], array_column($this->ask('truk saya mogok')['contacts'], 'name'));
        $this->assertSame(['Telepon kantor', 'Email'], array_column($this->ask('telepon kantor')['contacts'], 'name'));

        $quote = $this->postJson('/asisten/penawaran', ['service' => 'Sewa Forklift 5 Ton', 'location' => 'Gresik', 'schedule' => '10 hari'])->assertOk()->json();
        $this->assertStringContainsString('Lokasi: Gresik', $quote['text']);
        $this->assertStringContainsString(rawurlencode('Lokasi: Gresik'), $quote['contacts'][0]['url']);
        $this->postJson('/asisten/penawaran', [])->assertStatus(422);
    }

    public function test_pertanyaan_yang_belum_terjawab_dicatat_tanpa_data_pribadi(): void
    {
        $this->assertStringContainsString('belum punya jawaban', $this->ask('resep nasi goreng, kirim ke budi@contoh.test atau 0812-3456-7890')['text']);
        $this->ask('resep nasi goreng, kirim ke budi@contoh.test atau 0812-3456-7890');
        $row = AssistantQuestion::sole();
        $this->assertSame(2, $row->hits);
        $this->assertStringNotContainsString('budi@', $row->question);
        $this->assertStringNotContainsString('3456', $row->question);
        $this->postJson('/asisten', ['question' => str_repeat('a', 301)])->assertStatus(422);
    }

    public function test_laporan_pelanggaran_terenkripsi_dan_bisa_dilacak(): void
    {
        $this->assertSame('lapor', $this->ask('saya mau lapor korupsi')['action']['type']);
        $code = $this->postJson('/asisten/lapor', [
            'category' => 'Kecurangan (fraud)', 'what' => 'Isi rahasia', 'who' => 'Seseorang', 'when' => 'Kemarin', 'where' => 'Gudang', 'how' => 'Kronologi',
        ])->assertOk()->json('code');

        $row = DB::table('wbs_reports')->first();
        $this->assertStringNotContainsString('Isi rahasia', $row->what);
        $this->assertStringNotContainsString(str_replace('-', '', $code), json_encode($row));

        WbsReport::first()->update(['status' => 'investigasi', 'response' => 'Sedang kami periksa']);
        $this->postJson('/asisten/lacak', ['code' => strtolower($code)])->assertJson(['found' => true, 'status' => 'Investigasi', 'response' => 'Sedang kami periksa']);
        $this->postJson('/asisten/lacak', ['code' => 'SALAH'])->assertJson(['found' => false]);
        $this->postJson('/asisten/lapor', [])->assertStatus(422);
    }

    public function test_asisten_dibatasi_jumlah_pesannya(): void
    {
        for ($i = 0; $i < 40; $i++) {
            $this->postJson('/asisten', ['question' => 'halo']);
        }
        $this->postJson('/asisten', ['question' => 'halo'])->assertStatus(429);
    }

    public function test_situs_tersedia_dalam_tiga_bahasa(): void
    {
        foreach (Page::all() as $page) {
            foreach (['en', 'zh'] as $lang) {
                $html = $this->get(rtrim("/$lang$page->url", '/'))->assertOk()->getContent();
                $this->assertStringNotContainsString('asli-->', $html);
                $this->assertDoesNotMatchRegularExpression('~<a [^>]*href="/(?!en|zh|unduh|documents|media)~', $html, "$lang $page->url");
            }
        }
        $this->assertSame([], \App\Models\Translation::whereNull('en')->orWhereNull('zh')->pluck('source')->all());

        $this->get('/en/layanan-pcs/persewaan-alat-berat/sewa-forklift-5-ton')->assertSee('5-Tonne Forklift Rental')->assertSee('Max. 4.5 tonnes')->assertSee('lang="en"', false);
        $this->get('/zh/profil-pcs')->assertSee('公司简介')->assertSee('hreflang="x-default"', false);
        $this->get('/en/tidak-ada')->assertNotFound();
        $this->get('/en/minta-penawaran')->assertRedirect('/en/hubungi-pcs?tanya=Request%20a%20quote');
        $this->get('/')->assertSee('Lihat layanan')->assertDontSee('id="teks"', false);
    }

    public function test_halopcs_menjawab_sesuai_bahasa(): void
    {
        $ask = fn ($lang, $question) => $this->postJson("/$lang/asisten", compact('question'))->assertOk()->json();
        $this->assertStringContainsString('President Director', $ask('en', 'who is the president director')['text']);
        $this->assertSame('/en/layanan-pcs/persewaan-alat-berat/sewa-forklift-5-ton', $ask('en', 'which forklift for a load of 4 tons')['links'][0]['url']);
        $this->assertSame('penawaran', $ask('en', 'Request a quote: 5-Tonne Forklift Rental')['action']['type']);
        $this->assertStringContainsString('总裁', $ask('zh', '总裁是谁')['text']);
        $this->assertSame('penawaran', $ask('zh', '叉车租赁多少钱')['action']['type']);
        $this->postJson('/en/asisten/lapor', ['category' => 'Fraud', 'what' => 'x', 'who' => 'x', 'when' => 'x', 'where' => 'x', 'how' => 'x'])->assertOk();
        $this->assertSame('Kecurangan (fraud)', WbsReport::sole()->category);
    }

    public function test_prapemuatan_tidak_dihitung_dan_ukuran_gambar_diingat(): void
    {
        $post = \App\Models\Post::published()->firstOrFail();
        $views = $post->views;
        $this->get($post->url, ['Sec-Purpose' => 'prefetch'])->assertOk()->assertSee('speculationrules', false);
        $this->assertSame($views, $post->fresh()->views);
        $this->get($post->url)->assertOk();
        $this->assertSame($views + 1, $post->fresh()->views);

        $first = (string) pic('pcs-building-solusi-sarana-logistik-petrokopindo.webp');
        $this->assertStringContainsString('/_w/480/', $first);
        \App\Support\Thumbs::forget();
        $this->assertSame($first, (string) pic('pcs-building-solusi-sarana-logistik-petrokopindo.webp'));
        $this->assertSame('src="/media/tidak-ada.webp" decoding="async"', (string) pic('tidak-ada.webp'));
    }

    public function test_lowongan_tertutup_setelah_batas_lamaran(): void
    {
        $vacancy = Vacancy::create(['title' => 'Operator Forklift', 'slug' => 'operator-forklift', 'body' => '<p>SIO</p>', 'is_published' => true, 'deadline' => today()]);
        $this->get('/karir')->assertSee('Operator Forklift');
        $this->assertStringContainsString('Operator Forklift', $this->ask('ada lowongan?')['text']);

        $vacancy->update(['deadline' => today()->subDay()]);
        $this->get($vacancy->url)->assertNotFound();
        $this->assertStringContainsString('belum ada lowongan', $this->ask('ada lowongan?')['text']);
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
