<?php

namespace App\Admin;

use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ClientResource extends Resource
{
    public string $key = 'klien';

    public string $label = 'Logo klien';

    public string $singular = 'klien';

    public string $model = Client::class;

    public array $search = ['name'];

    public function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort')->orderBy('id');
    }

    public function columns(): array
    {
        return ['Logo' => fn ($c) => ['image' => $c->logo], 'Nama' => 'name', 'Status' => 'is_published'];
    }

    public function fields(?Model $record): array
    {
        return [
            Field::make('text', 'name', 'Nama')->required(),
            Field::make('image', 'logo', 'Logo')->required(),
            Field::make('url', 'url', 'Website'),
            Field::make('toggle', 'is_published', 'Tampilkan')->side()->default(true),
            Field::make('number', 'sort', 'Urutan')->side(),
        ];
    }
}
