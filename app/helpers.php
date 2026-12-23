<?php

use App\Models\Setting;
use App\Support\Thumbs;
use Illuminate\Support\HtmlString;

if (! function_exists('setting')) {
    /** Nilai pengaturan situs yang diisi dari CMS. */
    function setting(string $key, mixed $default = null): mixed
    {
        $value = Setting::cached()[$key] ?? null;

        return $value === null || $value === '' || $value === [] ? $default : $value;
    }
}

if (! function_exists('media')) {
    function media(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return preg_match('~^(https?:)?/~', $path) ? $path : '/media/'.ltrim($path, '/');
    }
}

if (! function_exists('thumb')) {
    /** Alamat versi kecil sebuah gambar, atau aslinya kalau versi itu tidak ada. */
    function thumb(?string $path, int $width = 480): ?string
    {
        return $path && ! preg_match('~^(https?:)?/~', $path) && in_array($width, Thumbs::sizes($path)[0], true) ? '/media/'.Thumbs::path($path, $width) : media($path);
    }
}

if (! function_exists('pic')) {
    /** Atribut src, srcset, dan sizes untuk <img>, memakai versi kecil kalau sudah dibuat. */
    function pic(?string $path, string $sizes = '100vw'): HtmlString
    {
        $src = media($path);
        if (! $src) {
            return new HtmlString('src="data:,"');
        }

        [$widths, $full] = preg_match('~^(https?:)?/~', $path) ? [[], 0] : Thumbs::sizes($path);
        $set = array_map(fn ($w) => '/media/'.Thumbs::path($path, $w)." {$w}w", $widths);
        if ($set) {
            $set[] = $src.' '.$full.'w';
        }

        return new HtmlString('src="'.e($src).'" decoding="async"'.($set ? ' srcset="'.e(implode(', ', $set)).'" sizes="'.e($sizes).'"' : ''));
    }
}

if (! function_exists('asset_v')) {
    /** URL aset dengan versi, supaya browser mengambil file baru setelah diubah. */
    function asset_v(string $path): string
    {
        $file = public_path($path);

        return '/'.$path.'?v='.(is_file($file) ? filemtime($file) : '0');
    }
}

if (! function_exists('icon')) {
    function icon(?string $name, int $size = 24): HtmlString
    {
        static $cache = [];
        $name = $name && preg_match('/^[a-z0-9-]+$/', $name) ? $name : 'circle-check';

        if (! isset($cache[$name])) {
            $file = resource_path("icons/$name.svg");
            $cache[$name] = is_file($file) ? file_get_contents($file) : file_get_contents(resource_path('icons/circle-check.svg'));
        }

        return new HtmlString(str_replace('<svg', '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'"', $cache[$name]));
    }
}

if (! function_exists('page_path')) {
    /** Alamat halaman tanpa awalan bahasa. */
    function page_path(): string
    {
        return '/'.trim(preg_replace('~^(en|zh)(/|$)~', '', request()->path()), '/');
    }
}

if (! function_exists('tanggal')) {
    function tanggal(?\DateTimeInterface $date): string
    {
        return $date ? \Illuminate\Support\Carbon::instance($date)->locale(app()->getLocale())->isoFormat(\App\Support\Tr::lang() === 'zh' ? 'YYYY年M月D日' : 'D MMMM YYYY') : '';
    }
}

if (! function_exists('ask_url')) {
    /** Tautan yang membuka HaloPCS dengan pertanyaan yang sudah terisi. */
    function ask_url(?string $question = null): string
    {
        return '/hubungi-pcs'.(trim((string) $question) !== '' ? '?tanya='.rawurlencode(mb_substr(trim($question), 0, 200)) : '');
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $number, ?string $text = null): string
    {
        $number = preg_replace('/\D+/', '', (string) $number);
        $number = preg_replace('/^0/', '62', $number);

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }
}
