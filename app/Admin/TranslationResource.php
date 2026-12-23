<?php

namespace App\Admin;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TranslationResource extends Resource
{
    public string $key = 'terjemahan';

    public string $label = 'Terjemahan';

    public string $singular = 'terjemahan';

    public string $model = Translation::class;

    public array $search = ['source', 'en', 'zh'];

    public bool $canCreate = false;

    public ?string $intro = 'Teks Indonesia yang baru atau diubah muncul paling atas sampai terjemahannya diisi. Selama kosong, pengunjung melihat teks Indonesianya. {1}, {2} mewakili angka dan jangan dihapus.';

    public function ordered(Builder $query): Builder
    {
        return $query->orderByRaw("case when en is null or en = '' or zh is null or zh = '' then 0 else 1 end")->orderBy('id');
    }

    public function title(Model $record): string
    {
        return Str::limit($record->source, 70);
    }

    public function columns(): array
    {
        return [
            'Teks Indonesia' => fn ($t) => Str::limit($t->source, 90),
            'Inggris' => fn ($t) => Str::limit((string) $t->en, 60) ?: 'Belum diisi',
            'Mandarin' => fn ($t) => Str::limit((string) $t->zh, 40) ?: 'Belum diisi',
        ];
    }

    public function fields(?Model $record): array
    {
        return [
            Field::make('textarea', 'source', 'Teks Indonesia')->required()->help('Harus sama persis dengan teks di halaman. Untuk mengubah isinya, ubah di halamannya.'),
            Field::make('textarea', 'en', 'Inggris'),
            Field::make('textarea', 'zh', 'Mandarin'),
        ];
    }
}
