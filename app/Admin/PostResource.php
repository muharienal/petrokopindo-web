<?php

namespace App\Admin;

use App\Models\Category;
use App\Models\Post;
use App\Models\Redirect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PostResource extends Resource
{
    public string $key = 'artikel';

    public string $label = 'Berita & artikel';

    public string $singular = 'artikel';

    public string $model = Post::class;

    public ?string $intro = 'Tanggal terbit di masa depan membuat artikel terjadwal otomatis.';

    public function query(): Builder
    {
        return Post::query()->with('categories');
    }

    public function ordered(Builder $query): Builder
    {
        return $query->orderByRaw('published_at is null desc')->latest('published_at');
    }

    public function newRecord(): Model
    {
        return new Post(['published_at' => now()]);
    }

    public function columns(): array
    {
        return [
            'Judul' => 'title',
            'Kategori' => fn ($p) => $p->categories->pluck('name')->join(', '),
            'Terbit' => 'published_at',
            'Dibaca' => fn ($p) => number_format($p->views, 0, ',', '.'),
            'Status' => fn ($p) => ! $p->is_published ? 'Draf' : ($p->isLive() ? 'Terbit' : 'Terjadwal'),
        ];
    }

    public function fields(?Model $record): array
    {
        return [
            Field::make('text', 'title', 'Judul')->required(),
            Field::make('textarea', 'excerpt', 'Ringkasan')->rules('max:400')->help('Tampil di daftar berita.'),
            Field::make('richtext', 'body', 'Isi artikel')->required(),
            Field::make('toggle', 'is_published', 'Terbitkan')->side(),
            Field::make('datetime', 'published_at', 'Tanggal terbit')->side()->required(),
            Field::make('multiselect', 'categories', 'Kategori')->side()->options(Category::orderBy('name')->pluck('name', 'id')->all()),
            Field::make('image', 'image', 'Gambar utama')->side(),
            Field::make('slug', 'slug', 'Alamat artikel')->side()->required()->rules('max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'),
            Field::make('text', 'meta_title', 'Judul di Google')->side(),
            Field::make('textarea', 'meta_description', 'Deskripsi di Google')->side()->rules('max:320'),
        ];
    }

    public function rules(?Model $record): array
    {
        return [
            'slug' => [Rule::unique('posts', 'slug')->ignore($record?->id), Rule::unique('pages', 'path'), Rule::notIn(['admin', 'media', 'documents', 'assets', 'cari', 'minta-penawaran', 'unduh', 'up'])],
            'categories.*' => ['integer', 'exists:categories,id'],
        ];
    }

    public function fill(Model $record, array $values): void
    {
        $old = $record->exists ? $record->slug : null;
        unset($values['categories']);
        parent::fill($record, $values);
        $record->user_id ??= auth()->id();

        if ($old && $old !== $record->slug) {
            Redirect::where('from', $record->slug)->delete();
            Redirect::updateOrCreate(['from' => $old], ['to' => $record->url]);
        }
    }

    public function saved(Model $record, array $values): void
    {
        $record->categories()->sync($values['categories'] ?? []);
    }

    public function publicUrl(Model $record): ?string
    {
        return $record->url;
    }
}
