<?php

namespace App\Providers;

use App\Models\MenuItem;
use App\Models\User;
use App\Support\Knowledge;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Gate::define('content', fn (User $u) => in_array($u->role, ['admin', 'editor'], true));
        Gate::define('manage', fn (User $u) => $u->role === 'admin');
        // Sengaja tidak termasuk admin: laporan pelanggaran hanya untuk auditor internal.
        Gate::define('wbs', fn (User $u) => $u->role === 'auditor');

        RateLimiter::for('forms', fn (Request $r) => [
            Limit::perMinute(5)->by($r->ip()),
            Limit::perDay(40)->by($r->ip()),
        ]);

        RateLimiter::for('assistant', fn (Request $r) => Limit::perMinute(40)->by($r->ip()));

        // Asisten selalu memakai isi website yang terbaru
        foreach ([\App\Models\Page::class, \App\Models\Post::class, \App\Models\Document::class, \App\Models\Client::class] as $model) {
            $model::saved(fn () => Knowledge::forget());
            $model::deleted(fn () => Knowledge::forget());
        }

        View::composer('partials.header', fn ($view) => $view->with([
            'menu' => MenuItem::tree(),
            'menuImages' => \App\Models\Page::published()->whereIn('type', ['service', 'solution'])->whereNotNull('card_image')->get(['path', 'card_image'])->pluck('card_image', 'url'),
        ]));
    }
}
