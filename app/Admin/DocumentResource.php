<?php

namespace App\Admin;

use App\Models\Document;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DocumentResource extends Resource
{
    public string $key = 'dokumen';

    public string $label = 'Dokumen & sertifikat';

    public string $singular = 'dokumen';

    public string $model = Document::class;

    public ?string $intro = 'Berkas di sini bisa diunduh siapa saja. Jangan unggah dokumen internal.';

    public function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort')->orderBy('id');
    }

    public function columns(): array
    {
        return ['Judul' => 'title', 'Jenis' => 'category', 'Diunduh' => 'downloads', 'Status' => 'is_published'];
    }

    public function fields(?Model $record): array
    {
        $file = Field::make('file', 'file', 'Berkas')->help('PDF, Office, atau ZIP. Maksimal 50 MB.');

        return [
            Field::make('text', 'title', 'Judul')->required(),
            Field::make('textarea', 'description', 'Keterangan'),
            $record?->file ? $file : $file->required(),
            Field::make('select', 'category', 'Jenis')->options(['Dokumen' => 'Dokumen', 'Sertifikat' => 'Sertifikat', 'Kebijakan' => 'Kebijakan'])->side()->required()->help('Sertifikat juga tampil di halaman Sertifikat ISO dan beranda.'),
            Field::make('image', 'image', 'Gambar pratinjau')->side(),
            Field::make('toggle', 'is_published', 'Terbitkan')->side()->default(true),
            Field::make('number', 'sort', 'Urutan')->side(),
        ];
    }
}
