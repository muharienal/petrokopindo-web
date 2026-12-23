<?php

namespace App\Support;

use App\Models\Client;
use App\Models\Document;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;

/**
 * Isi website yang dipecah menjadi potongan pendek dan bisa dicari.
 * Asisten hanya mengutip potongan ini, jadi jawabannya selalu berasal dari isi website.
 */
class Knowledge
{
    private const KEY = 'assistant.index.2';

    public static function forget(): void
    {
        Cache::forget(self::KEY);
    }

    /** @return array{rows: array, df: array<string, int>, avg: float} */
    public static function index(): array
    {
        return Cache::rememberForever(self::KEY, function () {
            $rows = self::passages();
            $df = [];
            $total = 0;
            foreach ($rows as &$row) {
                $title = Words::split($row['title']);
                $topic = Words::split($row['page']);
                $body = Words::split($row['text']);
                // Judul paling menentukan isi, jadi bobotnya lebih besar.
                $row['tf'] = array_count_values([...$title, ...$title, ...$title, ...$topic, ...$topic, ...$body]);
                $row['len'] = array_sum($row['tf']);
                $total += $row['len'];
                foreach (array_keys($row['tf']) as $word) {
                    $df[$word] = ($df[$word] ?? 0) + 1;
                }
            }

            return ['rows' => $rows, 'df' => $df, 'avg' => $total / max(1, count($rows))];
        });
    }

    /**
     * Peringkat BM25. "cover" adalah bagian pertanyaan yang benar-benar ditemukan, dipakai untuk menilai yakin tidaknya jawaban.
     *
     * @return array<int, array>
     */
    public static function search(string $question, int $limit = 3): array
    {
        $index = self::index();
        $count = count($index['rows']);
        $weights = [];
        foreach (array_unique(Words::split($question)) as $word) {
            $word = isset($index['df'][$word]) ? $word : self::closest((string) $word, $index['df']);
            $df = $index['df'][$word] ?? 0;
            $weights[$word] = log(1 + ($count - $df + .5) / ($df + .5));
        }
        if (! $weights) {
            return [];
        }

        $found = [];
        foreach ($index['rows'] as $row) {
            // Isi artikel hanya ada dalam bahasa Indonesia
            if ($row['post'] && Tr::lang() !== 'id') {
                continue;
            }
            $score = $hit = 0;
            foreach ($weights as $word => $idf) {
                if ($tf = $row['tf'][$word] ?? 0) {
                    $score += $idf * $tf * 2.2 / ($tf + 1.2 * (.4 + .6 * $row['len'] / $index['avg']));
                    $hit += $idf;
                }
            }
            if ($score) {
                $cover = $hit / array_sum($weights);
                $found[] = ['score' => $score * $row['weight'] * $cover ** 1.5, 'cover' => $cover] + $row;
            }
        }
        usort($found, fn ($a, $b) => $b['score'] <=> $a['score']);

        return array_slice($found, 0, $limit);
    }

    /** Salah ketik satu-dua huruf tetap dikenali. */
    private static function closest(string $word, array $df): string
    {
        if (strlen($word) < 5 || preg_match('/\d/', $word)) {
            return $word;
        }
        $best = $word;
        $min = strlen($word) > 7 ? 3 : 2;
        foreach ($df as $known => $n) {
            $known = (string) $known;
            if (abs(strlen($known) - strlen($word)) < $min && $known[0] === $word[0] && ($d = levenshtein($word, $known)) < $min) {
                [$best, $min] = [$known, $d];
            }
        }

        return $best;
    }

    public static function plain(?string $html): string
    {
        $html = preg_replace(['~<li[^>]*>~i', '~</(p|li|h\d|tr|div|ul|ol)>|<br\s*/?>~i', '~</t[dh]>~i'], ["\n• ", "\n", ' '], (string) $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace(['/[ \t\x{A0}]+/u', '/ *\n\s*/u', '/•\s*•/u'], [' ', "\n", '•'], $text));
    }

    private static function passages(): array
    {
        $rows = [];
        $add = function (string $page, string $url, string $title, string $text, float $weight = 1, bool $post = false) use (&$rows) {
            if (trim($text) !== '') {
                $rows[] = compact('page', 'url', 'title', 'text', 'weight', 'post');
            }
        };

        foreach (Page::published()->get() as $page) {
            $name = $page->path === '/' ? 'Beranda' : $page->title;
            $add($name, $page->url, $page->title, (string) $page->summary, .9);
            if ($stats = $page->data['stats'] ?? []) {
                $add('Profil perusahaan', '/profil-pcs', 'PCS dalam angka', collect($stats)->map(fn ($s) => '• '.$s['label'].': '.$s['value'])->join("\n"));
            }
            if ($group = $page->data['group'] ?? []) {
                $add('Profil perusahaan', '/profil-pcs', 'Perusahaan dalam grup PCS', collect($group)->map(fn ($g) => '• '.$g['name'].', '.lcfirst($g['role']))->join("\n"));
            }
            foreach ($page->sections ?? [] as $s) {
                self::section($s, $name, $page->url, $add);
            }
        }

        foreach (Post::published()->get() as $post) {
            $parts = preg_split('~<h[23][^>]*>(.*?)</h[23]>~is', (string) $post->body, -1, PREG_SPLIT_DELIM_CAPTURE);
            $add($post->title, $post->url, $post->title, self::plain($parts[0]) ?: (string) $post->excerpt, .62, true);
            for ($i = 1; $i + 1 < count($parts); $i += 2) {
                $add($post->title, $post->url, self::plain($parts[$i]), self::plain($parts[$i + 1]), .55, true);
            }
        }

        $documents = Document::published()->get();
        $add('Pusat dokumen', '/pusat-dokumen-digital', 'Dokumen yang bisa diunduh', $documents->map(fn ($d) => '• '.$d->title.': '.$d->description)->join("\n"));
        $add('Klien', '/', 'Klien dan pelanggan PCS', 'Beberapa perusahaan yang bekerja sama dengan PCS: '.Client::published()->pluck('name')->join(', ').'.', 1.6);

        return $rows;
    }

    private static function section(array $s, string $page, string $url, callable $add): void
    {
        $head = trim($s['heading'] ?? '') ?: $page;
        $items = $s['items'] ?? [];
        $intro = self::plain($s['intro'] ?? '');
        $outro = self::plain($s['outro'] ?? '');
        $wrap = fn (string $list) => trim(implode("\n", array_filter([$intro, $list, $outro])));
        $pair = fn ($i) => '• '.trim($i['title'] ?? '').(self::plain($i['text'] ?? '') !== '' ? ': '.str_replace("\n", ' ', self::plain($i['text'])) : '');

        switch ($s['type'] ?? '') {
            case 'text': case 'quote': case 'callout':
                $add($page, $url, $head, self::plain($s['body'] ?? ''));
                break;
            case 'cards':
                $add($page, $url, $head, $wrap(collect($items)->map($pair)->join("\n")));
                break;
            case 'steps':
                $n = 0;
                $add($page, $url, $head, $wrap(collect($items)->map(function ($i) use ($pair, &$n) {
                    return ++$n.'. '.mb_substr($pair($i), 2);
                })->join("\n")));
                break;
            case 'list':
                $add($page, $url, $head, $wrap(collect($items)->map(fn ($i) => '• '.$i['title'].(! empty($i['note']) ? ' ('.$i['note'].')' : ''))->join("\n")));
                break;
            case 'faq':
                foreach ($items as $i) {
                    $add($page, $url, $i['q'] ?? '', self::plain($i['a'] ?? ''), 1.1);
                }
                break;
            case 'accordion':
                foreach ($items as $i) {
                    $add($page, $url, $i['title'] ?? '', self::plain($i['text'] ?? ''), .8);
                }
                break;
            case 'timeline':
                $add($page, $url, $head, collect($items)->map(fn ($i) => '• '.$i['year'].': '.$i['title'])->join("\n"));
                foreach ($items as $i) {
                    $add($page, $url, $i['title'], $i['year'].'. '.self::plain($i['text'] ?? ''), .8);
                }
                break;
            case 'people':
                $add($page, $url, $head, collect($items)->map(fn ($i) => '• '.$i['name'].', '.$i['role'])->join("\n"));
                break;
            case 'stats':
                $add($page, $url, $head, collect($items)->map(fn ($i) => '• '.$i['label'].': '.$i['value'])->join("\n"));
                break;
            case 'table':
                $add($page, $url, $head, $wrap(collect($items)->map(fn ($i) => '• '.implode(', ', array_filter([$i['c1'] ?? '', $i['c2'] ?? '', $i['c3'] ?? ''])))->join("\n")));
                break;
        }
    }
}
