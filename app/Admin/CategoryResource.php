<?php

namespace App\Admin;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class CategoryResource extends Resource
{
    public string $key = 'kategori';

    public string $label = 'Kategori artikel';

    public string $singular = 'kategori';

    public string $model = Category::class;

    public array $search = ['name'];

    public function query(): Builder
    {
        return Category::query()->withCount('posts');
    }

    public function columns(): array
    {
        return ['Nama' => 'name', 'Artikel' => 'posts_count'];
    }

    public function fields(?Model $record): array
    {
        return [
            Field::make('text', 'name', 'Nama')->required()->rules('max:100'),
            Field::make('slug', 'slug', 'Alamat')->required()->rules('max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'),
        ];
    }

    public function rules(?Model $record): array
    {
        return ['slug' => [Rule::unique('categories', 'slug')->ignore($record?->id)]];
    }
}
