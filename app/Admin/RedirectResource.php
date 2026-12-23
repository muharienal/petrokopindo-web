<?php

namespace App\Admin;

use App\Models\Redirect;
use App\Support\Html;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class RedirectResource extends Resource
{
    public string $key = 'pengalihan';

    public string $label = 'Pengalihan URL';

    public string $singular = 'pengalihan';

    public string $ability = 'manage';

    public string $model = Redirect::class;

    public array $search = ['from', 'to'];

    public ?string $intro = 'Menjaga tautan lama tetap berfungsi dan peringkat Google tidak hilang.';

    public function columns(): array
    {
        return ['Dari' => fn ($r) => '/'.$r->from, 'Ke' => 'to', 'Dipakai' => 'hits'];
    }

    public function fields(?Model $record): array
    {
        return [
            Field::make('text', 'from', 'Alamat lama')->required()->rules('max:191')->help('Tanpa domain, contoh: bisnis/angkutan-truk'),
            Field::make('url', 'to', 'Alamat baru')->required()->help('Contoh: /layanan-pcs/jasa-angkutan-truk'),
        ];
    }

    public function rules(?Model $record): array
    {
        return ['from' => [Rule::unique('redirects', 'from')->ignore($record?->id)]];
    }

    public function fill(Model $record, array $values): void
    {
        $values['from'] = trim($values['from'], '/ ');
        $values['to'] = Html::url($values['to']);
        parent::fill($record, $values);
    }

    public function title(Model $record): string
    {
        return '/'.$record->from;
    }
}
