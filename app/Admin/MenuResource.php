<?php

namespace App\Admin;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MenuResource extends Resource
{
    public string $key = 'menu';

    public string $label = 'Menu navigasi';

    public string $singular = 'menu';

    public string $ability = 'manage';

    public string $model = MenuItem::class;

    public array $search = ['label', 'url'];

    public function query(): Builder
    {
        return MenuItem::query()->with('parent');
    }

    public function ordered(Builder $query): Builder
    {
        return $query->orderByRaw('coalesce(parent_id, id)')->orderByRaw('parent_id is not null')->orderBy('sort');
    }

    public function columns(): array
    {
        return ['Label' => fn ($m) => ($m->parent_id ? '— ' : '').$m->label, 'Induk' => fn ($m) => $m->parent?->label, 'Tujuan' => 'url', 'Urutan' => 'sort', 'Status' => 'is_published'];
    }

    public function fields(?Model $record): array
    {
        return [
            Field::make('text', 'label', 'Label')->required(),
            Field::make('url', 'url', 'Tujuan')->required()->help('Contoh: /profil-pcs atau https://...'),
            Field::make('text', 'description', 'Keterangan singkat')->help('Tampil di menu turunan.'),
            Field::make('select', 'parent_id', 'Menu induk')->side()->options(MenuItem::whereNull('parent_id')->when($record, fn ($q) => $q->where('id', '!=', $record->id))->orderBy('sort')->pluck('label', 'id')->all()),
            Field::make('number', 'sort', 'Urutan')->side(),
            Field::make('toggle', 'is_published', 'Tampilkan')->side()->default(true),
        ];
    }

    public function rules(?Model $record): array
    {
        return ['parent_id' => [fn ($attr, $value, $fail) => $value && $record && MenuItem::where('parent_id', $record->id)->exists() ? $fail('Menu ini punya turunan, jadi tidak bisa dipindah ke bawah menu lain.') : null]];
    }

    public function title(Model $record): string
    {
        return $record->label;
    }
}
