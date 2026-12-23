<?php

namespace App\Support;

use App\Models\AssistantQuestion;
use App\Models\AssistantTopic;
use App\Models\Page;
use App\Models\Vacancy;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * HaloPCS. Urutannya: unit alat berat yang disebut, topik khusus dari CMS, lalu isi website.
 * Kontak hanya diberikan saat pengunjung membutuhkannya. Kalau tidak yakin, asisten mengatakannya terus terang.
 */
class Assistant
{
    private const ASK_TEAM = 'Bicara dengan tim PCS';

    private Collection $units;

    public function ask(string $question, ?string $context = null): array
    {
        // Saran yang ditekan dikembalikan ke teks aslinya, pertanyaan bebas dipadankan istilahnya
        $asked = $question = trim(Str::limit($question, 300, ''));
        $question = Tr::source($question) ?? Terms::toIndonesian($question);
        $context = $context ? (Tr::source($context) ?? $context) : null;
        $this->units = Page::published()->ofType('product')->get();
        $words = Words::split($question);

        $unit = $this->unit($question);
        $topic = $this->topic($question);

        // Pertanyaan lanjutan seperti "harganya berapa?" mengacu ke pembahasan sebelumnya.
        $follows = $context && ! $unit && count($words) <= 3 && ! array_diff($words, Words::split('ketentuan syarat aturan operator bbm solar minimal minimum mobilisasi ppn jam termasuk harga spesifikasi spek kapasitas tinggi angkat berat bucket ukuran sewa penawaran detail unit'));
        if ($follows && (! $topic || in_array($topic->action, ['penawaran', 'jawab'], true))) {
            $unit = $this->unit($context);
        }

        if ($pick = $this->pickForklift($question, $unit !== null)) {
            return $pick;
        }
        if ($unit && $this->asksTerms($words) && ! in_array('harga', $words, true) && in_array($topic?->action, [null, 'penawaran', 'jawab'], true)) {
            return $this->aboutUnit($unit, $words);
        }
        if ($topic && ($topic->action !== 'jawab' || ! $unit)) {
            return $this->fromTopic($topic, $question, $unit, $context);
        }
        if ($unit) {
            return $this->aboutUnit($unit, $words);
        }

        if (count($words) <= 3 && $category = $this->category($words)) {
            return $this->aboutCategory($category);
        }

        $found = Knowledge::search($question);
        if ($context && (! $found || $found[0]['cover'] < .6) && count($words) <= 3) {
            $found = Knowledge::search($question.' '.$context) ?: $found;
        }
        if ($found && $found[0]['cover'] >= .55 && $found[0]['score'] > 2.2) {
            return $this->fromSite($found);
        }
        if ($service = $this->service($question)) {
            $page = Page::published()->where('title', $service)->first();

            return $this->reply((string) $page->summary, ['links' => [['label' => $page->title, 'url' => $page->url]], 'suggestions' => ['Minta penawaran', self::ASK_TEAM], 'context' => $service]);
        }

        return $this->unknown($question, $found, $asked);
    }

    /** Rangkuman permintaan penawaran, siap dikirim ke kontak yang tepat. */
    public function quote(array $data): array
    {
        $labels = ['service' => 'Layanan', 'location' => 'Lokasi', 'schedule' => 'Jadwal', 'detail' => 'Kebutuhan'];
        $lines = collect($labels)->map(fn ($label, $key) => filled($data[$key] ?? null) ? Tr::text($label).": {$data[$key]}" : null)->filter()->values();
        $service = Tr::source($data['service']) ?? $data['service'];

        return $this->reply(
            "Rangkuman kebutuhan Anda:\n".$lines->map(fn ($l) => "• $l")->join("\n")."\nPilih kontak di bawah. Pesannya sudah terisi, tinggal Anda kirim.",
            ['contacts' => $this->contacts($service.' '.($data['detail'] ?? ''), Tr::text('Halo {nama}, saya ingin meminta penawaran.')."\n".$lines->join("\n")), 'context' => $service],
        );
    }

    /** @return array<int, string> */
    public static function starters(): array
    {
        return ['Layanan apa saja yang tersedia?', 'Minta penawaran', 'Pilih forklift untuk muatan 4 ton', 'Di mana lokasi kantor dan gudang?', 'Apakah ada lowongan kerja?', self::ASK_TEAM];
    }

    private function reply(string $text, array $more = []): array
    {
        $reply = $more + ['text' => $this->fill(Tr::lines($text)), 'links' => [], 'contacts' => [], 'suggestions' => [], 'action' => null, 'context' => null];
        $reply['links'] = array_map(fn ($l) => ['label' => Tr::lines($l['label']), 'url' => Tr::url($l['url'])], $reply['links']);
        $reply['contacts'] = array_map(fn ($c) => ['name' => Tr::text($c['name']), 'role' => Tr::text($c['role'])] + $c, $reply['contacts']);
        $reply['suggestions'] = array_map(fn ($s) => Tr::text($s), $reply['suggestions']);
        if (isset($reply['title'])) {
            $reply['title'] = Tr::lines($reply['title']);
        }
        if (isset($reply['action']['options'])) {
            $reply['action']['options'] = array_map(fn ($o) => Tr::text($o), $reply['action']['options']);
        }
        if (isset($reply['action']['service'])) {
            $reply['action']['service'] = Tr::lines($reply['action']['service']);
        }

        return $reply;
    }

    private function fill(string $text): string
    {
        $hours = collect(setting('hours') ?: [])->map(fn ($h) => "• {$h['day']}, {$h['time']}")->join("\n");

        return strtr($text, [
            '{alamat}' => (string) setting('address'), '{telepon}' => (string) setting('phone'), '{email}' => (string) setting('email'),
            '{jam}' => $hours ?: Tr::text('Jam kantor belum tercantum di website. Tim kami bisa memastikannya.'),
        ]);
    }

    private function topic(string $question): ?AssistantTopic
    {
        $asked = Words::split($question);
        $raw = ' '.trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($question))).' ';
        $best = null;
        $top = 0;

        foreach (AssistantTopic::published()->get() as $topic) {
            foreach (preg_split('/[,\n]+/', $topic->keywords) as $phrase) {
                $phrase = trim(mb_strtolower($phrase));
                if ($phrase === '') {
                    continue;
                }
                $need = Words::split($phrase);
                $exact = str_contains($raw, " $phrase ");
                // "siapa kamu" menyusut menjadi "siapa". Frasa seperti ini hanya cocok kalau ditulis utuh.
                if (! $exact && count($need) < count(preg_split('/\s+/', $phrase))) {
                    continue;
                }
                if (! $exact && (! $need || array_diff($need, $asked))) {
                    continue;
                }
                $score = max(1, count($need)) + ($exact ? .5 : 0);
                // Satu kata kunci di tengah pertanyaan panjang belum tentu menjadi maksudnya.
                if ($topic->action === 'jawab' && count($need) < 2 && count($asked) > 3) {
                    $score -= .8;
                }
                if ($score > $top && $score >= .9) {
                    [$best, $top] = [$topic, $score];
                }
            }
        }

        return $best;
    }

    private function fromTopic(AssistantTopic $topic, string $question, ?Page $unit, ?string $context): array
    {
        $about = $unit?->title ?? (($category = $this->category(Words::split($question))) ? 'Sewa '.$category : null) ?? ($this->service($question) ?: (count(Words::split($question)) <= 3 ? $context : null));
        $more = [
            'links' => $topic->link_url ? [['label' => $topic->link_label ?: 'Buka halaman', 'url' => $topic->link_url]] : [],
            'suggestions' => $this->lines($topic->suggestions),
            'context' => $about,
        ];
        $text = $topic->answer;

        switch ($topic->action) {
            case 'kontak':
                if (preg_match('/telepon|telpon|telp|email|faks|fax/i', $question)) {
                    $more['contacts'] = $this->office();
                    $more['suggestions'] = [self::ASK_TEAM];
                    break;
                }
                $more['contacts'] = $this->contacts($question.' '.$about, $about ? Tr::text('Halo {nama}, saya ingin bertanya tentang {hal}.', ['hal' => Tr::lines($about)]) : Tr::text('Halo {nama}, saya ingin bertanya.'));
                break;
            case 'penawaran':
                $more['action'] = ['type' => 'penawaran', 'service' => $about, 'options' => Page::published()->ofType('service')->pluck('title')->all()];
                if ($unit) {
                    $text .= "\n".$this->terms($unit);
                    $more['links'] = [['label' => $unit->title, 'url' => $unit->url]];
                }
                break;
            case 'lowongan':
                $open = Vacancy::open()->latest()->get();
                $text = $open->isEmpty() ? $text : "Posisi yang sedang dibuka:\n".$open->map(fn ($v) => '• '.$v->title.($v->deadline ? ' ('.tanggal($v->deadline).')' : ''))->join("\n");
                $more['links'] = $open->take(4)->map(fn ($v) => ['label' => $v->title, 'url' => $v->url])->all() ?: $more['links'];
                break;
            case 'lapor':
                $more['action'] = ['type' => 'lapor', 'options' => \App\Models\WbsReport::CATEGORIES];
                break;
            case 'lacak':
                $more['action'] = ['type' => 'lacak'];
                break;
        }

        return $this->reply(trim($text), $more);
    }

    private function service(string $question): ?string
    {
        $asked = Words::split($question);
        $skip = ['jasa', 'umum', 'proyek', 'mobile', 'unit', 'berat', 'alat', 'dan', 'layan', 'sewa'];

        return Page::published()->ofType('service')->get()
            ->map(fn ($p) => [$p->title, count(array_diff(array_intersect(Words::split($p->title), $asked), $skip))])
            ->filter(fn ($x) => $x[1] > 0)->sortByDesc(fn ($x) => $x[1])->first()[0] ?? null;
    }

    /** Unit yang disebut lengkap dengan ukurannya, misalnya "forklift 5 ton" atau "PC200". */
    private function unit(string $question): ?Page
    {
        $flat = fn (string $s) => preg_replace(['/(\d)[.,]0\b/', '/[^a-z0-9]/'], ['$1', ''], str_replace('m³', ' m3', mb_strtolower($s)));
        $words = Words::split($question);
        foreach ($this->units as $unit) {
            $type = Words::split($unit->data['category'] ?? '');
            $size = $flat($unit->data['capacity'] ?? '');
            $named = ! array_diff($type, $words) || (in_array('loader', $words, true) && in_array('loader', $type, true));
            $isPc = str_starts_with($size, 'pc');
            if ($size && ($named || $isPc) && preg_match('/(?<![0-9])'.preg_quote($isPc ? $size : preg_replace('/(ton|m3)$/', '', $size), '/').($isPc ? '(?![0-9])' : '(ton|t|m3|kubik|kali)?(?![0-9])').'/', $flat($question))) {
                return $unit;
            }
        }

        return null;
    }

    /** "Muatan 4 ton pakai forklift apa?" dijawab dengan unit terkecil yang beban amannya cukup. */
    private function pickForklift(string $question, bool $named): ?array
    {
        $words = Words::split($question);
        if (! preg_match('/(\d+(?:[.,]\d+)?)\s*(ton|kg)\b/iu', $question, $m)
            || array_intersect($words, ['truk', 'tronton', 'trailer', 'angkut', 'kirim', 'wingbox', 'gudang'])
            || ! preg_match($named ? '/muatan|beban|barang|pilih|cocok/i' : '/muat|beban|berat(nya)?\s|angkat|pilih|cocok|kuat|sanggup|barang/i', $question)) {
            return null;
        }
        $load = (float) str_replace(',', '.', $m[1]) / (strtolower($m[2]) === 'kg' ? 1000 : 1);
        $label = str_replace('.', ',', (string) $load);
        $safe = $this->units->map(fn ($p) => [$p, (float) str_replace(',', '.', $p->data['max_load'] ?? '')])->filter(fn ($x) => $x[1] > 0)->sortBy(fn ($x) => $x[1]);
        $fit = $safe->first(fn ($x) => $x[1] >= $load);

        if (! $fit) {
            return $safe->isEmpty() ? null : $this->reply(Tr::text('Muatan {berat} ton melebihi beban aman forklift kami, yaitu {maks} ton. Tim kami bisa menyarankan alat lain.', ['berat' => Tr::number($label), 'maks' => Tr::number(str_replace('.', ',', (string) $safe->last()[1]))]), ['suggestions' => [self::ASK_TEAM], 'links' => [['label' => 'Katalog alat berat', 'url' => '/katalog-sewa-alat-berat']]]);
        }
        [$unit, $max] = $fit;

        return $this->reply(Tr::text('Untuk muatan {berat} ton, pilihan yang sesuai adalah {unit}. Beban amannya sampai {maks} ton.', ['berat' => Tr::number($label), 'unit' => Tr::text(Str::after($unit->title, 'Sewa ')), 'maks' => Tr::number(str_replace('.', ',', (string) $max))])."\nBatas ini bisa berkurang kalau muatan panjang, titik beratnya jauh dari garpu, atau diangkat tinggi. Tim kami akan memastikannya sebelum unit dikirim.", [
            'links' => [['label' => $unit->title, 'url' => $unit->url]],
            'suggestions' => ['Minta penawaran', 'Apa saja ketentuan sewanya?'],
            'context' => $unit->title,
        ]);
    }

    private function asksTerms(array $words): bool
    {
        return (bool) array_intersect($words, Words::split('ketentuan syarat aturan operator bbm solar minimal minimum mobilisasi ppn jam termasuk'));
    }

    /** Jenis alat tanpa ukuran, misalnya "sewa forklift". */
    private function category(array $words): ?string
    {
        return $this->units->map(fn ($u) => $u->data['category'] ?? '')->filter()->unique()->first(fn ($c) => ! array_diff(Words::split($c), $words));
    }

    private function aboutCategory(string $category): array
    {
        $units = $this->units->filter(fn ($u) => ($u->data['category'] ?? '') === $category);
        $list = $units->map(fn ($u) => '• '.Str::after($u->title, 'Sewa ').(($s = $u->data['specs'][0] ?? null) ? ': '.$s['label'].', '.$s['value'] : ''))->join("\n");

        return $this->reply(Tr::text('Pilihan {jenis} yang kami sewakan:', ['jenis' => mb_strtolower(Tr::text($category))])."\n".$list, [
            'links' => [['label' => 'Katalog alat berat', 'url' => '/katalog-sewa-alat-berat']],
            'suggestions' => [...($category === 'Forklift' ? ['Pilih forklift untuk muatan 4 ton'] : []), 'Minta penawaran', 'Apa saja ketentuan sewanya?'],
            'context' => 'Sewa '.$category,
        ]);
    }

    private function aboutUnit(Page $unit, array $words): array
    {
        $specs = collect($unit->data['specs'] ?? [])->map(fn ($s) => "• {$s['label']}: {$s['value']}")->join("\n");
        $asksTerms = $this->asksTerms($words);
        $text = $asksTerms ? Tr::text('Ketentuan {unit}:', ['unit' => Tr::text(lcfirst($unit->title))])."\n".$this->terms($unit) : trim($unit->summary."\n".$specs);

        return $this->reply($text, [
            'links' => [['label' => $unit->title, 'url' => $unit->url]],
            'suggestions' => $asksTerms ? ['Minta penawaran', 'Apa spesifikasinya?'] : ['Minta penawaran', 'Apa saja ketentuan sewanya?'],
            'context' => $unit->title,
        ]);
    }

    private function terms(Page $unit): string
    {
        return collect($unit->data['terms'] ?? [])->map(fn ($t) => '• '.$t['text'])->join("\n") ?: 'Ketentuan unit ini disampaikan bersama penawaran.';
    }

    private function fromSite(array $found): array
    {
        $first = $found[0];
        $links = collect($found)->filter(fn ($r) => $r['score'] > $first['score'] * .6)->unique('url')->take(2)
            ->map(fn ($r) => ['label' => $r['page'], 'url' => $r['url']])->values()->all();

        return $this->reply($this->trim(Tr::lines($first['text'])), ['title' => $first['title'], 'links' => $links, 'suggestions' => ['Minta penawaran', self::ASK_TEAM], 'context' => $first['page']]);
    }

    /** Potong di akhir baris atau kalimat, bukan di tengah kata. */
    private function trim(string $text, int $max = 520): string
    {
        if (mb_strlen($text) <= $max) {
            return $text;
        }
        $cut = mb_substr($text, 0, $max);
        $end = max((int) mb_strrpos($cut, "\n"), (int) mb_strrpos($cut, '. ') + 1, (int) mb_strrpos($cut, '。') + 1);

        return rtrim($end > 120 ? mb_substr($cut, 0, $end) : Str::beforeLast($cut, ' ').'…')."\n".Tr::text('Selengkapnya ada di halaman berikut.');
    }

    private function unknown(string $question, array $found, string $asked): array
    {
        if (count(Words::split($asked)) || Tr::lang() === 'zh') {
            AssistantQuestion::note($asked);
        }
        $links = collect($found)->filter(fn ($r) => $r['cover'] >= .35)->unique('url')->take(2)->map(fn ($r) => ['label' => $r['page'], 'url' => $r['url']])->values()->all();

        return $this->reply('Maaf, saya belum punya jawaban pasti untuk itu.'.($links ? ' Mungkin halaman ini membantu, atau tanyakan langsung ke tim kami.' : ' Coba tulis dengan kata lain, atau tanyakan langsung ke tim kami.'), [
            'links' => $links,
            'suggestions' => [self::ASK_TEAM, 'Layanan apa saja yang tersedia?'],
        ]);
    }

    /** Kontak yang bidangnya disebut. Kalau tidak ada, kontak umum (yang bidangnya dikosongkan). */
    private function contacts(string $about, string $message): array
    {
        $asked = Words::split(str_ireplace('customer service', '', $about));
        $all = collect(setting('whatsapp') ?: [])->filter(fn ($c) => filled($c['number'] ?? null));
        $named = $all->filter(fn ($c) => array_intersect(Words::split($c['name']), $asked) && blank($c['topics'] ?? null));
        $match = $named->isNotEmpty() ? $named : $all->filter(fn ($c) => array_intersect(Words::split($c['topics'] ?? ''), $asked));
        $general = $all->filter(fn ($c) => blank($c['topics'] ?? null));

        return ($match->isNotEmpty() ? $match : ($general->isNotEmpty() ? $general : $all))->map(fn ($c) => [
            'type' => 'wa', 'name' => $c['name'], 'role' => $c['role'] ?? '', 'label' => $c['number'],
            'url' => wa_link($c['number'], strtr($message, ['{nama}' => $c['name']])),
        ])->values()->all();
    }

    private function office(): array
    {
        return array_values(array_filter([
            setting('phone') ? ['type' => 'tel', 'name' => 'Telepon kantor', 'role' => '', 'label' => setting('phone'), 'url' => 'tel:'.preg_replace('/[^0-9+]/', '', setting('phone'))] : null,
            setting('email') ? ['type' => 'mail', 'name' => 'Email', 'role' => '', 'label' => setting('email'), 'url' => 'mailto:'.setting('email')] : null,
        ]));
    }

    private function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }
}
