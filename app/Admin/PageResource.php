<?php

namespace App\Admin;

use App\Models\Page;
use App\Models\Redirect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PageResource extends Resource
{
    public string $model = Page::class;

    public array $search = ['title', 'path'];

    private const TYPES = [
        'page' => ['halaman', 'Halaman', 'halaman', ''],
        'service' => ['layanan', 'Layanan', 'layanan', 'layanan-pcs/'],
        'solution' => ['solusi', 'Solusi industri', 'solusi', ''],
        'product' => ['alat-berat', 'Katalog alat berat', 'unit', 'layanan-pcs/persewaan-alat-berat/'],
    ];

    public function __construct(private string $type)
    {
        [$this->key, $this->label, $this->singular] = self::TYPES[$type];
        $this->intro = match ($type) {
            'page' => 'Beranda, profil perusahaan, dan halaman lain.',
            'service' => 'Enam bidang usaha. Urutannya dipakai di beranda dan menu layanan.',
            'solution' => 'Halaman kebutuhan industri yang tampil di Solusi Industri.',
            'product' => 'Unit sewa yang tampil di katalog alat berat.',
        };
    }

    public function query(): Builder
    {
        return Page::query()->where('type', $this->type);
    }

    public function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort')->orderBy('title');
    }

    public function newRecord(): Model
    {
        return new Page(['type' => $this->type, 'path' => self::TYPES[$this->type][3], 'is_published' => true]);
    }

    public function columns(): array
    {
        $columns = ['Judul' => 'title', 'Alamat' => fn ($p) => $p->url];
        if ($this->type === 'product') {
            $columns = ['Unit' => 'title', 'Jenis' => fn ($p) => $p->data['category'] ?? '', 'Kapasitas' => fn ($p) => $p->data['capacity'] ?? ''];
        }

        return $columns + ['Status' => 'is_published', 'Diperbarui' => 'updated_at'];
    }

    public function fields(?Model $record): array
    {
        if ($record?->template === 'home') {
            return $this->homeFields();
        }

        $fields = [
            Field::make('text', 'title', 'Judul')->required(),
            Field::make('textarea', 'summary', 'Ringkasan')->help('Tampil di bawah judul dan di kartu halaman lain.')->rules('max:400'),
        ];

        if ($this->type === 'product') {
            $fields[] = Field::make('text', 'data.category', 'Jenis alat')->required()->help('Contoh: Forklift, Wheel loader, Excavator. Dipakai sebagai filter katalog.');
            $fields[] = Field::make('text', 'data.capacity', 'Kapasitas atau kelas')->help('Contoh: 5 ton, 1,7 m³, PC-200');
            $fields[] = Field::make('text', 'data.max_load', 'Beban aman untuk pemilih unit (ton)')->help('Hanya untuk forklift, contoh: 4,5. Unit muncul di pemilih beban di halaman katalog. Isi angka paling aman, kosongkan supaya tidak ditampilkan.')->rules('nullable', 'regex:/^\d+([.,]\d+)?$/');
            $fields[] = Field::make('repeater', 'data.specs', 'Spesifikasi')->children([Field::make('text', 'label', 'Nama'), Field::make('text', 'value', 'Nilai')]);
            $fields[] = Field::make('repeater', 'data.terms', 'Ketentuan sewa')->children([Field::make('text', 'text', 'Ketentuan')]);
            $fields[] = Field::make('repeater', 'data.gallery', 'Foto tambahan')->children([Field::make('image', 'image', 'Foto'), Field::make('text', 'alt', 'Keterangan')]);
        }

        if ($record?->template === 'catalog') {
            $fields[] = Field::make('text', 'data.picker_title', 'Judul pemilih forklift');
            $fields[] = Field::make('textarea', 'data.picker_text', 'Teks pemilih forklift');
        }

        $fields[] = Sections::field();
        $fields[] = Field::make('text', 'cta.title', 'Judul ajakan di akhir halaman')->help('Kosongkan untuk memakai ajakan standar dari Pengaturan.');
        $fields[] = Field::make('textarea', 'cta.text', 'Teks ajakan');
        $fields[] = Field::make('image', 'cta.image', 'Foto ajakan');

        $listImage = $this->type === 'service' ? [Field::make('image', 'data.list_image', 'Gambar kartu di halaman Layanan')->side()->help('Kosongkan untuk memakai gambar kartu yang sama dengan beranda.')] : [];

        return array_merge($fields, [
            Field::make('toggle', 'is_published', 'Terbitkan')->side()->default(true),
            Field::make('text', 'path', 'Alamat halaman')->side()->required()->help('Tanpa garis miring di depan. Kalau diubah, alamat lama otomatis dialihkan ke yang baru.')->rules('max:191', 'regex:~^(/|[a-z0-9]+(?:[-/][a-z0-9]+)*)$~'),
            Field::make('number', 'sort', 'Urutan')->side(),
            Field::make('icon', 'icon', 'Ikon')->side(),
            Field::make('image', 'hero_image', 'Gambar judul')->side(),
            Field::make('image', 'card_image', 'Gambar kartu')->side(),
            ...$listImage,
            Field::make('text', 'meta_title', 'Judul di Google')->side()->help('Idealnya di bawah 60 karakter.'),
            Field::make('textarea', 'meta_description', 'Deskripsi di Google')->side()->rules('max:320')->help('Idealnya 120–155 karakter.'),
        ]);
    }

    private function homeFields(): array
    {
        return [
            Field::make('text', 'data.hero_title', 'Judul utama')->required(),
            Field::make('textarea', 'data.hero_text', 'Teks pembuka'),
            Field::make('text', 'data.cta1_label', 'Tombol utama'),
            Field::make('url', 'data.cta1_url', 'Tujuan tombol utama'),
            Field::make('text', 'data.cta2_label', 'Tombol kedua'),
            Field::make('url', 'data.cta2_url', 'Tujuan tombol kedua'),
            Field::make('image', 'data.hero_image', 'Foto pembuka'),
            Field::make('text', 'data.flow_title', 'Judul alur layanan'),
            Field::make('textarea', 'data.flow_text', 'Teks alur layanan'),
            Field::make('text', 'data.solution_title', 'Judul bagian solusi industri'),
            Field::make('repeater', 'data.stages', 'Tahap alur layanan')->children([Field::make('text', 'title', 'Tahap'), Field::make('icon', 'icon', 'Ikon'), Field::make('image', 'image', 'Gambar (menggantikan ikon)')]),
            Field::make('text', 'data.intro_title', 'Judul perkenalan'),
            Field::make('textarea', 'data.intro_text', 'Teks perkenalan'),
            Field::make('image', 'data.intro_image', 'Foto perkenalan'),
            Field::make('repeater', 'data.stats', 'Angka perusahaan')->children([Field::make('text', 'value', 'Angka'), Field::make('text', 'label', 'Keterangan')]),
            Field::make('text', 'data.cert_title', 'Judul sertifikasi'),
            Field::make('textarea', 'data.cert_text', 'Teks sertifikasi'),
            Field::make('text', 'data.group_title', 'Judul entitas grup'),
            Field::make('repeater', 'data.group', 'Entitas grup')->children([Field::make('text', 'name', 'Nama'), Field::make('text', 'role', 'Bidang'), Field::make('image', 'image', 'Logo')]),
            Field::make('text', 'data.social_title', 'Judul bagian Instagram'),
            Field::make('textarea', 'data.social_text', 'Teks bagian Instagram'),
            Field::make('repeater', 'data.social', 'Unggahan Instagram (tampil 4 teratas)')->children([Field::make('image', 'image', 'Gambar unggahan'), Field::make('text', 'url', 'Tautan unggahan'), Field::make('text', 'alt', 'Keterangan gambar')]),
            Field::make('text', 'data.client_title', 'Judul daftar klien'),
            Field::make('text', 'meta_title', 'Judul di Google')->side(),
            Field::make('textarea', 'meta_description', 'Deskripsi di Google')->side()->rules('max:320'),
        ];
    }

    public function rules(?Model $record): array
    {
        return ['path' => [
            Rule::unique('pages', 'path')->ignore($record?->id),
            Rule::unique('posts', 'slug'),
            fn ($attr, $value, $fail) => in_array(explode('/', (string) $value)[0], ['admin', 'media', 'documents', 'assets', 'cari', 'minta-penawaran', 'unduh', 'up', 'sitemap.xml'], true) ? $fail('Alamat ini dipakai sistem. Pilih alamat lain.') : null,
        ]];
    }

    public function fill(Model $record, array $values): void
    {
        $old = $record->exists ? $record->path : null;
        parent::fill($record, $values);

        if ($old && $old !== $record->path) {
            Redirect::where('from', $record->path)->delete();
            Redirect::updateOrCreate(['from' => $old], ['to' => $record->url]);
        }
    }

    /** Halaman dengan fungsi khusus (kontak, karier, WBS, ...) tidak boleh terhapus. */
    public function canDelete(Model $record): bool
    {
        return ! $record->template;
    }

    public function publicUrl(Model $record): ?string
    {
        return $record->url;
    }
}
