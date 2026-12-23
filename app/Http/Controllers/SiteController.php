<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Client;
use App\Models\Document;
use App\Models\Page;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\Vacancy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class SiteController extends Controller
{
    public function home()
    {
        return $this->render(Page::where('path', '/')->firstOrFail());
    }

    /** Satu pintu untuk halaman, artikel, lalu pengalihan alamat lama. */
    public function show(string $path)
    {
        $path = trim($path, '/');

        if ($page = Page::where('path', $path)->first()) {
            if ($page->is_published || Gate::allows('content')) {
                return $this->render($page);
            }
        } elseif ($post = Post::with('categories')->where('slug', $path)->first()) {
            if ($post->isLive() || Gate::allows('content')) {
                return $this->post($post);
            }
        }

        if ($redirect = Redirect::where('from', $path)->first()) {
            $redirect->increment('hits');

            return redirect($redirect->to, 301);
        }

        abort(404);
    }

    private function render(Page $page)
    {
        $data = match ($page->template) {
            'home' => [
                'services' => Page::published()->ofType('service')->get(),
                'solutions' => Page::published()->ofType('solution')->get(),
                'posts' => Post::published()->with('categories')->latest('published_at')->limit(3)->get(),
                'clients' => Client::published()->get(),
                'certificates' => Document::published()->where('category', 'Sertifikat')->get(),
            ],
            'services' => ['items' => Page::published()->ofType('service')->get()],
            'solutions' => ['items' => Page::published()->ofType('solution')->get()],
            'catalog' => [
                'products' => Page::published()->ofType('product')->get(),
                'forklifts' => Page::published()->ofType('product')->get()
                    ->map(fn ($p) => ['page' => $p, 'load' => (float) str_replace(',', '.', $p->data['max_load'] ?? '')])
                    ->filter(fn ($f) => $f['load'] > 0)->sortBy('load')->values(),
            ],
            'documents' => ['documents' => Document::published()->get()->groupBy('category')],
            'career' => ['vacancies' => Vacancy::open()->latest()->get()],
            'news' => $this->news(),
            default => [],
        };

        $view = match (true) {
            $page->template && view()->exists("templates.{$page->template}") => "templates.{$page->template}",
            $page->type === 'product' => 'templates.product',
            default => 'templates.page',
        };

        if ($page->type === 'product') {
            $data['related'] = Page::published()->ofType('product')->where('id', '!=', $page->id)->get()
                ->sortByDesc(fn ($p) => ($p->data['category'] ?? '') === ($page->data['category'] ?? ''))->take(3);
        } elseif (in_array($page->type, ['service', 'solution'], true)) {
            $data['siblings'] = Page::published()->ofType($page->type)->get();
            if ($page->path === 'layanan-pcs/persewaan-alat-berat') {
                $data['products'] = Page::published()->ofType('product')->get();
            }
        }

        return view($view, ['page' => $page] + $data);
    }

    private function news(): array
    {
        $category = Category::where('slug', request('kategori'))->first();
        $q = trim((string) request('q'));

        return [
            'posts' => Post::published()->with('categories')->latest('published_at')
                ->when($category, fn ($query) => $query->whereHas('categories', fn ($c) => $c->whereKey($category->id)))
                ->when($q !== '', fn ($query) => $this->like($query, ['title', 'excerpt', 'body'], $q))
                ->paginate(9)->withQueryString(),
            'categories' => Category::whereHas('posts', fn ($p) => $p->published())->orderBy('name')->get(),
            'current' => $category,
            'q' => $q,
        ];
    }

    private function post(Post $post)
    {
        // Halaman yang baru disiapkan browser belum dihitung sebagai kunjungan
        if ($post->isLive() && ! auth()->check() && ! str_contains((string) request()->header('Sec-Purpose'), 'prefetch')) {
            Post::withoutTimestamps(fn () => $post->increment('views'));
        }

        $related = Post::published()->with('categories')->whereKeyNot($post->id)
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $post->categories->pluck('id')))
            ->latest('published_at')->limit(3)->get();

        return view('templates.post', compact('post', 'related'));
    }

    public function vacancy(string $slug)
    {
        return view('templates.vacancy', ['vacancy' => Vacancy::open()->where('slug', $slug)->firstOrFail()]);
    }

    private function like($query, array $columns, string $q)
    {
        foreach (array_slice(preg_split('/\s+/', $q), 0, 6) as $word) {
            $query->where(function ($w) use ($columns, $word) {
                foreach ($columns as $column) {
                    $w->orWhere($column, 'like', '%'.addcslashes($word, '%_\\').'%');
                }
            });
        }

        return $query;
    }

    public function download(Document $document)
    {
        abort_unless($document->is_published && Storage::disk('documents')->exists($document->file), 404);
        $document->increment('downloads');

        return redirect(Storage::disk('documents')->url($document->file));
    }

    public function sitemap()
    {
        $pages = Page::published()->get();
        $urls = $pages->map(fn ($p) => [url($p->url), $p->updated_at])
            ->concat(collect(['en', 'zh'])->flatMap(fn ($lang) => $pages->map(fn ($p) => [url(rtrim("/$lang$p->url", '/')), $p->updated_at])))
            ->concat(Post::published()->get()->map(fn ($p) => [url($p->url), $p->updated_at]))
            ->concat(Vacancy::open()->get()->map(fn ($v) => [url($v->url), $v->updated_at]));

        return response()->view('sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $body = app()->isProduction()
            ? "User-agent: *\nDisallow: /admin\nDisallow: /cari\n\nSitemap: ".url('/sitemap.xml')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($body)->header('Content-Type', 'text/plain');
    }
}
