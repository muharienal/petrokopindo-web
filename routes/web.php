<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\EnsureActive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* CMS */
Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'show'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login']);
    });

    Route::middleware(['auth', EnsureActive::class])->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('profil', [Admin\AuthController::class, 'profile'])->name('profile');
        Route::put('profil', [Admin\AuthController::class, 'updateProfile']);

        Route::middleware('can:content')->group(function () {
            Route::get('media', [Admin\MediaController::class, 'index'])->name('media.index');
            Route::post('media', [Admin\MediaController::class, 'store'])->name('media.store');
            Route::put('media/{media}', [Admin\MediaController::class, 'update'])->name('media.update');
            Route::delete('media/{media}', [Admin\MediaController::class, 'destroy'])->name('media.destroy');

            Route::get('pesan', [Admin\InboxController::class, 'inquiries'])->name('inquiries.index');
            Route::get('pesan/ekspor', [Admin\InboxController::class, 'exportInquiries'])->name('inquiries.export');
            Route::get('pesan/{inquiry}', [Admin\InboxController::class, 'inquiry'])->name('inquiries.show');
            Route::put('pesan/{inquiry}', [Admin\InboxController::class, 'updateInquiry'])->name('inquiries.update');
            Route::delete('pesan/{inquiry}', [Admin\InboxController::class, 'destroyInquiry'])->name('inquiries.destroy');
        });

        Route::middleware('can:manage')->group(function () {
            Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('settings');
            Route::put('pengaturan', [Admin\SettingController::class, 'update']);

            Route::get('lamaran', [Admin\InboxController::class, 'applications'])->name('applications.index');
            Route::get('lamaran/{application}', [Admin\InboxController::class, 'application'])->name('applications.show');
            Route::get('lamaran/{application}/cv', [Admin\InboxController::class, 'cv'])->name('applications.cv');
            Route::put('lamaran/{application}', [Admin\InboxController::class, 'updateApplication'])->name('applications.update');
            Route::delete('lamaran/{application}', [Admin\InboxController::class, 'destroyApplication'])->name('applications.destroy');
        });

        Route::middleware('can:wbs')->group(function () {
            Route::get('wbs', [Admin\WbsController::class, 'index'])->name('wbs.index');
            Route::get('wbs/{report}', [Admin\WbsController::class, 'show'])->name('wbs.show');
            Route::put('wbs/{report}', [Admin\WbsController::class, 'update'])->name('wbs.update');
            Route::get('wbs/{report}/berkas/{index}', [Admin\WbsController::class, 'file'])->whereNumber('index')->name('wbs.file');
        });

        // Izin per jenis data diperiksa di dalam controller.
        Route::controller(Admin\ResourceController::class)->prefix('{key}')->name('resource.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('buat', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{id}', 'edit')->whereNumber('id')->name('edit');
            Route::put('{id}', 'update')->whereNumber('id')->name('update');
            Route::delete('{id}', 'destroy')->whereNumber('id')->name('destroy');
        });
    });
});

/* Situs publik. Bahasa Indonesia tanpa awalan, bahasa lain memakai /en dan /zh. */
$public = function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    // Alamat lama yang dulu berisi formulir, sekarang dibuka oleh HaloPCS
    Route::get('cari', fn (Request $r) => redirect(ask_url((string) $r->query('q'))))->name('search');
    Route::get('minta-penawaran', fn (Request $r) => redirect(ask_url(trim('Minta penawaran '.$r->query('layanan')))))->name('quote');
    Route::get('unduh/{document}', [SiteController::class, 'download'])->name('download');
    Route::get('karir/{slug}', [SiteController::class, 'vacancy'])->name('vacancy');
    Route::get('sitemap.xml', [SiteController::class, 'sitemap']);
    Route::get('robots.txt', [SiteController::class, 'robots']);

    /* HaloPCS */
    Route::prefix('asisten')->controller(AssistantController::class)->group(function () {
        Route::post('/', 'ask')->middleware('throttle:assistant')->name('assistant');
        Route::post('penawaran', 'quote')->middleware('throttle:assistant');
        Route::post('lapor', 'report')->middleware('throttle:forms');
        Route::post('lacak', 'track')->middleware('throttle:forms');
    });

    Route::get('{path}', [SiteController::class, 'show'])->where('path', '.*');
};

foreach (['en', 'zh'] as $lang) {
    Route::prefix($lang)->name($lang.'.')->middleware("lang:$lang")->group($public);
}
$public();
