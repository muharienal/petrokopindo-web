<?php

namespace App\Support;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

/**
 * Terjemahan situs. Teks Indonesia adalah sumbernya, padanannya disimpan di tabel translations
 * dan bisa diubah lewat CMS. Teks yang belum punya padanan tampil dalam bahasa Indonesia dan dicatat.
 */
class Tr
{
    public const LOCALES = ['id' => ['ID', 'Indonesia', 'id', 'id'], 'en' => ['EN', 'English', 'en', 'en'], 'zh' => ['中文', '简体中文', 'zh_CN', 'zh-CN']];

    private const COMPANY = ' PT Petrokopindo Cipta Selaras (PCS), Gresik, Jawa Timur.';

    private const NUMBER = '/\d+(?:[.,–]\d+)*/u';

    private static string $lang = 'id';

    private static array $loaded = [];

    private static array $missing = [];

    public static function use(string $lang): void
    {
        self::$lang = isset(self::LOCALES[$lang]) ? $lang : 'id';
        app()->setLocale(self::LOCALES[self::$lang][2]);
    }

    public static function lang(): string
    {
        return self::$lang;
    }

    public static function forget(): void
    {
        self::$loaded = [];
        foreach (['en', 'zh'] as $lang) {
            Cache::forget("translations.$lang");
        }
    }

    public static function key(string $text): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $text)));
    }

    /** Terjemahkan teks. Nilai di {kurung} diisi setelah kalimatnya diterjemahkan. */
    public static function text(string $text, array $with = []): string
    {
        $out = self::$lang === 'id' ? $text : (self::find($text) ?? $text);

        return $with ? strtr($out, collect($with)->mapWithKeys(fn ($v, $k) => ['{'.$k.'}' => (string) $v])->all()) : $out;
    }

    /** Terjemahkan baris demi baris, untuk jawaban asisten. */
    public static function lines(string $text): string
    {
        return self::$lang === 'id' ? $text : implode("\n", array_map(fn ($l) => self::find($l) ?? $l, explode("\n", $text)));
    }

    /** Angka gaya Indonesia (4,5 dan 1.778) menjadi gaya bahasa yang dipakai. */
    public static function number(string $number): string
    {
        return self::$lang === 'id' ? $number : strtr($number, [',' => '.', '.' => ',']);
    }

    private static function dictionary(): array
    {
        $lang = self::$lang;

        return self::$loaded[$lang] ??= Cache::rememberForever("translations.$lang", function () use ($lang) {
            $to = $back = [];
            foreach (Translation::whereNotNull($lang)->where($lang, '!=', '')->get(['source', $lang]) as $row) {
                $to[self::key($row->source)] = $row->{$lang};
                $back[self::key($row->{$lang})] ??= $row->source;
            }

            return ['to' => $to, 'back' => $back];
        });
    }

    private static function find(string $text): ?string
    {
        $dict = self::dictionary()['to'];
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if ($text === '' || ! preg_match('/\p{L}/u', $text)) {
            return $text;
        }
        if (isset($dict[$k = mb_strtolower($text)])) {
            return $dict[$k];
        }
        if (($hit = self::byNumbers($text, $dict)) !== null) {
            return $hit;
        }

        if (str_ends_with($text, self::COMPANY)) {
            $head = self::find(substr($text, 0, -strlen(self::COMPANY)));

            return $head === null ? null : $head.(self::$lang === 'zh' ? 'PT Petrokopindo Cipta Selaras（PCS），东爪哇锦石。' : ' PT Petrokopindo Cipta Selaras (PCS), Gresik, East Java.');
        }
        if (str_contains($text, ' | ')) {
            [$head, $tail] = explode(' | ', $text, 2);

            return (self::find($head) ?? $head).' | '.$tail;
        }
        if (preg_match('/^(•|\d+\.)\s*(.+)$/u', $text, $m)) {
            return ($hit = self::find($m[2])) === null ? null : $m[1].' '.$hit;
        }
        if (preg_match('/^(Minta penawaran|Cara melamar posisi)\s+(.+)$/iu', $text, $m)) {
            return (self::find($m[1]) ?? self::find('Cara melamar')).': '.(self::find($m[2]) ?? $m[2]);
        }
        if (preg_match('/^(.+?) (\([^()]+\))$/u', $text, $m) && ($hit = $dict[mb_strtolower($m[1])] ?? null) !== null) {
            return $hit.' '.$m[2];
        }
        if (preg_match('/^(Buka menu)\s+(.+)$/u', $text, $m)) {
            return (self::find($m[1]) ?? $m[1]).' '.(self::find($m[2]) ?? $m[2]);
        }
        foreach ([': ', ', '] as $sign) {
            $parts = explode($sign, $text);
            for ($i = count($parts) - 1; $i > 0; $i--) {
                $left = implode($sign, array_slice($parts, 0, $i));
                $right = implode($sign, array_slice($parts, $i));
                $a = $dict[mb_strtolower($left)] ?? (isset($dict[$c = mb_strtolower($left).':']) ? preg_replace('/\s*[:：]$/u', '', $dict[$c]) : null) ?? self::byNumbers($left, $dict);
                $b = $dict[mb_strtolower($right)] ?? self::byNumbers($right, $dict);
                if ($a !== null || ($b !== null && mb_strlen($left) < 60)) {
                    return ($a ?? $left).$sign.($b ?? ($a !== null ? self::find($right) : null) ?? $right);
                }
            }
        }
        $sentences = preg_split('/(?<=[.?!])\s+/u', $text);
        if (count($sentences) > 1) {
            $done = array_map(fn ($s) => $dict[mb_strtolower($s)] ?? self::byNumbers($s, $dict), $sentences);
            if (! in_array(null, $done, true)) {
                return implode(self::$lang === 'zh' ? '' : ' ', $done);
            }
        }

        return null;
    }

    /** "Forklift 5 ton" memakai padanan "Forklift {1} ton", jadi tiap angka tidak perlu diterjemahkan sendiri. */
    private static function byNumbers(string $text, array $dict, bool $swap = true): ?string
    {
        $values = [];
        $shape = preg_replace_callback(self::NUMBER, function ($m) use (&$values) {
            $values[] = $m[0];

            return '{'.count($values).'}';
        }, $text);
        if (! $values || ! isset($dict[$k = mb_strtolower($shape)])) {
            return null;
        }

        return strtr($dict[$k], collect($values)->mapWithKeys(fn ($v, $i) => ['{'.($i + 1).'}' => $swap ? self::number($v) : $v])->all());
    }

    /** Kembalikan teks terjemahan ke sumbernya, misalnya saat pengunjung menekan saran pertanyaan. */
    public static function source(string $text): ?string
    {
        if (self::$lang === 'id') {
            return $text;
        }
        $back = self::dictionary()['back'];
        $text = trim($text);
        $hit = $back[self::key($text)] ?? self::byNumbers($text, $back);
        if ($hit === null && str_contains($text, ': ')) {
            [$a, $b] = explode(': ', $text, 2);
            $hit = ($a = self::source($a)) === null ? null : $a.' '.(self::source($b) ?? $b);
        }

        return $hit;
    }

    // ------------------------------------------------------------ Halaman HTML

    /** Terjemahkan halaman jadi: teks, atribut yang terbaca, data terstruktur, dan tautan internal. */
    public static function html(string $html): string
    {
        $parts = preg_split('~(<script\b.*?</script>|<style\b.*?</style>|<!--.*?-->|<[^>]+>)~s', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $keep = false;
        foreach ($parts as $i => $part) {
            if ($i % 2) {
                if ($part === '<!--asli-->' || $part === '<!--/asli-->') {
                    $keep = $part === '<!--asli-->';
                    $parts[$i] = '';
                } elseif (str_starts_with($part, '<script')) {
                    $parts[$i] = str_contains($part, 'application/ld+json') ? self::json($part) : $part;
                } elseif (($part[1] ?? '') !== '/' && ($part[1] ?? '') !== '!') {
                    $parts[$i] = self::tag($part, $keep);
                }
            } elseif (! $keep && trim($part) !== '') {
                preg_match('/^(\s*)(.*?)(\s*)$/su', $part, $m);
                $parts[$i] = $m[1].e(self::seen(html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'))).$m[3];
            }
        }
        self::record();

        return implode('', $parts);
    }

    private static function tag(string $tag, bool $keep): string
    {
        if (str_starts_with($tag, '<a ')) {
            $tag = preg_replace_callback('~ href="(/[^"]*)"~', fn ($m) => ' href="'.e(self::url(html_entity_decode($m[1]))).'"', $tag);
        }
        if ($keep) {
            return $tag;
        }
        $note = ! str_starts_with($tag, '<meta');
        $names = str_starts_with($tag, '<meta') && preg_match('/"(description|og:title|og:description)"/', $tag) ? 'content' : 'alt|aria-label|placeholder|title|data-alt|data-peek';

        return preg_replace_callback('~ ('.$names.')="([^"]+)"~u', fn ($m) => ' '.$m[1].'="'.e(self::seen(html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'), $note)).'"', $tag);
    }

    private static function json(string $script): string
    {
        return preg_replace_callback('~(<script[^>]*>)(.*?)(</script>)~s', function ($m) {
            $data = json_decode($m[2], true);
            if (! is_array($data)) {
                return $m[0];
            }
            $root = url('/');
            array_walk_recursive($data, function (&$v, $k) use ($root) {
                if (! is_string($v) || str_starts_with((string) $k, '@')) {
                    return;
                }
                if (str_starts_with($v, $root)) {
                    $v = $root.self::url(substr($v, strlen($root)) ?: '/');
                } elseif (in_array($k, ['name', 'text', 'headline'], true)) {
                    $v = self::find($v) ?? $v;
                }
            });

            return $m[1].json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG).$m[3];
        }, $script);
    }

    /** Tambahkan awalan bahasa ke alamat halaman. Berkas, unduhan, dan CMS tidak diubah. */
    public static function url(string $url): string
    {
        if (self::$lang === 'id' || ! str_starts_with($url, '/') || preg_match('~^/(/|(en|zh|admin|media|assets|documents|unduh|storage)(/|$)|favicon|sitemap|robots)~', $url)) {
            return $url;
        }
        if (preg_match('~^(/hubungi-pcs\?tanya=)(.+)$~', $url, $m)) {
            $url = $m[1].rawurlencode(self::find(rawurldecode($m[2])) ?? rawurldecode($m[2]));
        }

        return '/'.self::$lang.($url === '/' ? '' : $url);
    }

    private static function seen(string $text, bool $note = true): string
    {
        $hit = self::find($text);
        // Tanggal dan nama badan usaha memang sama di semua bahasa
        if ($hit === null && $note && preg_match('/\p{Ll}{3}/u', $text) && ! preg_match('/^(\d{1,2} \p{L}+ \d{4}|PT \p{Lu}.{0,60})$/u', $text)) {
            self::$missing[self::key($text)] = trim($text);
        }

        return $hit ?? $text;
    }

    /** Catat teks tanpa padanan supaya bisa dilengkapi di CMS. */
    private static function record(): void
    {
        if (! self::$missing) {
            return;
        }
        $rows = array_map(fn ($s) => ['fingerprint' => Translation::fingerprint($s), 'source' => mb_substr($s, 0, 5000), 'created_at' => now(), 'updated_at' => now()], array_values(self::$missing));
        self::$missing = [];
        rescue(fn () => Translation::insertOrIgnore($rows));
    }
}
