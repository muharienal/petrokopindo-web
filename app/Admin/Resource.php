<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/** Dasar untuk setiap jenis data yang dikelola lewat CMS. */
abstract class Resource
{
    public string $key;

    public string $label;

    public string $singular;

    public string $ability = 'content';

    public ?string $intro = null;

    public bool $canCreate = true;

    /** @var class-string<Model> */
    public string $model;

    /** Kolom yang dicari. */
    public array $search = ['title'];

    /** @return array<int, Field> */
    abstract public function fields(?Model $record): array;

    /** @return array<string, callable|string> judul kolom => atribut atau fungsi */
    abstract public function columns(): array;

    public function query(): Builder
    {
        return $this->model::query();
    }

    public function ordered(Builder $query): Builder
    {
        return $query->latest('id');
    }

    public function newRecord(): Model
    {
        return new $this->model;
    }

    public function find(string $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    /** Aturan tambahan yang perlu tahu data yang sedang diubah. */
    public function rules(?Model $record): array
    {
        return [];
    }

    public function fill(Model $record, array $values): void
    {
        foreach ($values as $name => $value) {
            if (str_contains($name, '.')) {
                [$attribute, $path] = explode('.', $name, 2);
                $data = $record->{$attribute} ?? [];
                Arr::set($data, $path, $value);
                $record->{$attribute} = $data;
            } else {
                $record->{$name} = $value;
            }
        }
    }

    public function saved(Model $record, array $values): void {}

    public function canDelete(Model $record): bool
    {
        return true;
    }

    public function publicUrl(Model $record): ?string
    {
        return null;
    }

    public function title(Model $record): string
    {
        return (string) ($record->title ?? $record->name ?? $record->label ?? '#'.$record->getKey());
    }
}
