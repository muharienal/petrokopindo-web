<?php

namespace Tests\Feature;

use App\Admin\Registry;
use App\Models\Document;
use App\Models\Inquiry;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use App\Models\WbsReport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsTest extends TestCase
{
    /** Mengirim ulang data halaman persis seperti yang dilakukan formulir. */
    private function payload(Page $page, array $override = []): array
    {
        return $override + [
            'title' => $page->title, 'summary' => $page->summary, 'path' => $page->path, 'is_published' => 1, 'sort' => $page->sort,
            'sections' => json_encode($page->sections), 'cta__title' => $page->cta['title'] ?? '', 'cta__text' => $page->cta['text'] ?? '',
        ];
    }

    public function test_tamu_dialihkan_dan_login_dibatasi(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->user('admin');
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'salah']);
        }
        $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'rahasia12345'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_berhasil_dan_akun_nonaktif_ditolak(): void
    {
        $user = $this->user('admin');
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'rahasia12345'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk();
        $user->update(['is_active' => false]);
        Auth::forgetGuards();
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'rahasia12345'])->assertSessionHasErrors('email');
    }

    public function test_semua_layar_admin_terbuka(): void
    {
        $this->actingAs($this->user('admin'));
        foreach (['/admin', '/admin/media', '/admin/pesan', '/admin/lamaran', '/admin/pengaturan', '/admin/profil', '/admin/pesan/ekspor'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (Registry::all() as $key => $resource) {
            $this->get("/admin/$key")->assertOk();
            $this->get("/admin/$key/buat")->assertStatus($resource->canCreate ? 200 : 404);
            if ($first = $resource->query()->first()) {
                $this->get("/admin/$key/{$first->getKey()}")->assertOk();
            }
        }
    }

    public function test_hak_akses_per_peran(): void
    {
        $report = WbsReport::create(['code_hash' => 'x', 'category' => 'a', 'what' => 'a', 'who' => 'a', 'when' => 'a', 'where' => 'a', 'how' => 'a']);

        $this->actingAs($this->user('editor'));
        $this->get('/admin/artikel')->assertOk();
        foreach (['/admin/pengaturan', '/admin/pengguna', '/admin/menu', '/admin/lamaran', '/admin/wbs', "/admin/wbs/$report->id"] as $url) {
            $this->get($url)->assertForbidden();
        }

        $this->actingAs($this->user('admin'))->get("/admin/wbs/$report->id")->assertForbidden();

        $this->actingAs($this->user('auditor'));
        $this->get("/admin/wbs/$report->id")->assertOk();
        foreach (['/admin/artikel', '/admin/pesan', '/admin/media', '/admin/pengguna', '/admin/pengaturan'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_menyimpan_halaman_tanpa_perubahan_tidak_merusak_isinya(): void
    {
        $this->actingAs($this->user('editor'));
        $keys = ['page' => 'halaman', 'service' => 'layanan', 'solution' => 'solusi'];
        foreach (Page::whereIn('type', array_keys($keys))->where('path', '!=', '/')->get() as $page) {
            $before = html_entity_decode(strip_tags($this->get($page->url)->getContent()));
            $this->put("/admin/{$keys[$page->type]}/$page->id", $this->payload($page, ['data__picker_title' => $page->data['picker_title'] ?? '', 'data__picker_text' => $page->data['picker_text'] ?? '', 'hero_image' => $page->hero_image, 'card_image' => $page->card_image, 'icon' => $page->icon, 'meta_title' => $page->meta_title, 'meta_description' => $page->meta_description]))
                ->assertSessionHasNoErrors()->assertRedirect();
            $after = html_entity_decode(strip_tags($this->get($page->url)->getContent()));
            $squash = fn ($t) => preg_replace('/\s+/u', ' ', $t);
            $this->assertSame($squash($before), $squash($after), $page->path);
        }
    }

    public function test_skrip_berbahaya_dibuang(): void
    {
        $this->actingAs($this->user('editor'));
        $page = Page::where('path', 'sejarah-pcs')->first();
        $sections = [
            ['type' => 'text', 'heading' => '<b>x</b>', 'body' => '<p onclick="x()">Aman</p><script>alert(1)</script><a href="javascript:alert(1)">t</a>', 'image' => '../../.env'],
            ['type' => 'callout', 'heading' => 'c', 'body' => '', 'button_label' => 'b', 'button_url' => 'javascript:alert(1)'],
            ['type' => '../../etc/passwd', 'heading' => 'z'],
        ];
        $this->put("/admin/halaman/$page->id", $this->payload($page, ['sections' => json_encode($sections)]))->assertSessionHasNoErrors();
        $saved = $page->fresh()->sections;
        $this->assertCount(2, $saved);
        $this->assertStringNotContainsString('script', json_encode($saved));
        $this->assertStringNotContainsString('onclick', json_encode($saved));
        $this->assertSame('', $saved[0]['image']);
        $this->assertSame('', $saved[1]['button_url']);
        $this->get('/sejarah-pcs')->assertOk()->assertSee('Aman')->assertDontSee('<b>x</b>', false);
    }

    public function test_mengubah_alamat_membuat_pengalihan(): void
    {
        $this->actingAs($this->user('editor'));
        $page = Page::where('path', 'sejarah-pcs')->first();
        $this->put("/admin/halaman/$page->id", $this->payload($page, ['path' => 'sejarah']))->assertSessionHasNoErrors();
        $this->get('/sejarah-pcs')->assertRedirect('/sejarah');
        $this->put("/admin/halaman/$page->id", $this->payload($page->fresh(), ['path' => 'sejarah-pcs']))->assertSessionHasNoErrors();
        $this->get('/sejarah-pcs')->assertOk();
        $this->put("/admin/halaman/$page->id", $this->payload($page->fresh(), ['path' => 'admin/x']))->assertSessionHasErrors('path');
    }

    public function test_halaman_sistem_tidak_bisa_dihapus(): void
    {
        $this->actingAs($this->user('admin'));
        $page = Page::where('template', 'contact')->first();
        $this->delete("/admin/halaman/$page->id")->assertForbidden();
        $this->assertModelExists($page);
    }

    public function test_menulis_artikel(): void
    {
        $this->actingAs($this->user('editor'));
        $this->post('/admin/artikel', ['title' => 'Uji', 'slug' => 'uji', 'body' => '<h2>Halo</h2><table><tbody><tr><td>1</td></tr></tbody></table>', 'published_at' => now()->subHour()->format('Y-m-d\TH:i'), 'is_published' => 1, 'categories' => [1]])->assertSessionHasNoErrors();
        $this->get('/uji')->assertOk()->assertSee('<td>1</td>', false);
        $this->post('/admin/artikel', ['title' => 'Uji', 'slug' => 'uji', 'body' => 'x', 'published_at' => now()])->assertSessionHasErrors('slug');
        $this->assertSame('Editor', Post::where('slug', 'uji')->first()->author->name);
    }

    public function test_unggah_gambar_dan_perlindungan_gambar_terpakai(): void
    {
        Storage::fake('media');
        $this->actingAs($this->user('editor'));
        $this->postJson('/admin/media', ['file' => UploadedFile::fake()->create('x.php', 5, 'text/x-php')])->assertStatus(422);
        $this->postJson('/admin/media', ['file' => UploadedFile::fake()->createWithContent('palsu.jpg', '<?php echo 1;')])->assertStatus(422);
        $path = $this->postJson('/admin/media', ['file' => UploadedFile::fake()->image('Foto Gudang.jpg', 2500, 1000)])->assertOk()->json('path');
        Storage::disk('media')->assertExists($path);
        $media = Media::where('path', $path)->first();
        $this->assertSame(1920, $media->width);

        $post = Post::first();
        $post->update(['image' => $path]);
        $this->delete("/admin/media/$media->id")->assertSessionHasErrors('media');
        $post->update(['image' => null]);
        $this->delete("/admin/media/$media->id")->assertSessionHasNoErrors();
        Storage::disk('media')->assertMissing($path);
    }

    public function test_dokumen_menolak_berkas_html_dan_php(): void
    {
        Storage::fake('documents');
        $this->actingAs($this->user('editor'));
        $data = ['title' => 'D', 'category' => 'Dokumen', 'is_published' => 1];
        foreach (['x.php', 'x.html', 'x.svg'] as $name) {
            $this->post('/admin/dokumen', $data + ['file' => UploadedFile::fake()->createWithContent($name, '<html><script>1</script></html>')])->assertSessionHasErrors('file');
        }
        $this->post('/admin/dokumen', $data + ['file' => UploadedFile::fake()->create('Laporan.pdf', 10, 'application/pdf')])->assertSessionHasNoErrors();
        Storage::disk('documents')->assertExists(Document::latest('id')->first()->file);
    }

    public function test_pengaturan_tersimpan_dan_tampil(): void
    {
        $this->actingAs($this->user('admin'));
        $data = collect(Setting::cached())->map(fn ($v) => is_array($v) ? json_encode($v) : $v)->all();
        $this->put('/admin/pengaturan', ['phone' => '(031) 1111111', 'announcement_on' => 1, 'announcement_text' => 'Libur nasional'] + $data)->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Libur nasional');
        $this->assertSame('(031) 1111111', $this->postJson('/asisten', ['question' => 'telepon kantor'])->json('contacts.0.label'));
        $this->put('/admin/pengaturan', ['ga_id' => '"><script>'] + $data)->assertSessionHasErrors('ga_id');
    }

    public function test_admin_tidak_bisa_mengunci_diri_sendiri(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin);
        $this->put("/admin/pengguna/$admin->id", ['name' => 'A', 'email' => $admin->email, 'role' => 'editor', 'is_active' => 0])->assertSessionHasErrors(['role', 'is_active']);
        $this->delete("/admin/pengguna/$admin->id")->assertForbidden();
        $this->post('/admin/pengguna', ['name' => 'B', 'email' => 'b@example.test', 'role' => 'editor', 'is_active' => 1, 'password' => 'pendek'])->assertSessionHasErrors('password');
        $this->post('/admin/pengguna', ['name' => 'B', 'email' => 'b@example.test', 'role' => 'editor', 'is_active' => 1, 'password' => 'cukuppanjang1'])->assertSessionHasNoErrors();
        $this->assertTrue(User::where('email', 'b@example.test')->exists());
    }

    public function test_ekspor_csv_tidak_menjalankan_rumus(): void
    {
        Inquiry::create(['name' => '=HYPERLINK("x")', 'phone' => '+62812', 'message' => 'x']);
        $csv = $this->actingAs($this->user('admin'))->get('/admin/pesan/ekspor')->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString("'+62812", $csv);
    }

    public function test_sinkronisasi_isi_tidak_menghapus_data_lain(): void
    {
        $user = $this->user('editor');
        $posts = \App\Models\Post::count();
        \App\Models\Setting::put(['phone' => '0800', 'whatsapp' => [['name' => 'Reza', 'number' => '0812', 'role' => 'x']]]);
        \App\Models\AssistantTopic::query()->delete();
        $old = \App\Models\Post::where('slug', 'like', '%outsourcing-alat-berat')->first();
        $old->update(['body' => '<p><a href="https://wa.me/62812">Reza</a></p>']);
        $page = Page::where('path', 'profil-pcs')->first();
        $title = $page->title;
        $page->update(['title' => 'Lama', 'hero_image' => 'lama.webp']);

        $this->artisan('app:sync-content', ['--force' => true])->assertSuccessful();

        $this->assertSame($title, $page->fresh()->title);
        $this->assertNotSame('lama.webp', $page->fresh()->hero_image);
        $this->assertSame('0800', setting('phone'));
        $this->assertSame($posts, \App\Models\Post::count());
        $this->assertModelExists($user);
        $this->assertStringNotContainsString('wa.me', $old->fresh()->body);
        $this->assertSame('Halo Bengkel PCS', last(setting('whatsapp'))['name']);
        $this->assertGreaterThan(20, \App\Models\AssistantTopic::count());
        $this->assertSame(37, Page::count());
    }

    public function test_semua_gambar_halaman_tersedia(): void
    {
        preg_match_all('/"([\w\-.\/]+\.(?:webp|png|jpe?g))"/i', file_get_contents(database_path('seeders/data/pages.json')), $m);
        $this->assertNotEmpty($m[1]);
        foreach (array_unique($m[1]) as $file) {
            $this->assertFileExists(public_path('media/'.$file));
        }
    }
}
