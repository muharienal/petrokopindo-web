<?php

namespace App\Admin;

use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class VacancyResource extends Resource
{
    public string $key = 'lowongan';

    public string $label = 'Lowongan kerja';

    public string $singular = 'lowongan';

    public string $model = Vacancy::class;

    public ?string $intro = 'Lowongan otomatis tidak tampil setelah batas lamaran lewat.';

    public function columns(): array
    {
        return ['Posisi' => 'title', 'Bidang' => 'department', 'Batas lamaran' => 'deadline', 'Status' => 'is_published'];
    }

    public function fields(?Model $record): array
    {
        return [
            Field::make('text', 'title', 'Posisi')->required(),
            Field::make('textarea', 'summary', 'Ringkasan'),
            Field::make('richtext', 'body', 'Tugas dan persyaratan')->required(),
            Field::make('toggle', 'is_published', 'Terbitkan')->side(),
            Field::make('slug', 'slug', 'Alamat')->side()->required()->rules('max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'),
            Field::make('text', 'department', 'Bidang')->side(),
            Field::make('text', 'location', 'Lokasi')->side()->default('Gresik'),
            Field::make('select', 'type', 'Jenis')->side()->required()->options(['Penuh waktu' => 'Penuh waktu', 'Kontrak' => 'Kontrak', 'Magang' => 'Magang']),
            Field::make('date', 'deadline', 'Batas lamaran')->side(),
        ];
    }

    public function rules(?Model $record): array
    {
        return ['slug' => [Rule::unique('vacancies', 'slug')->ignore($record?->id)]];
    }

    public function publicUrl(Model $record): ?string
    {
        return $record->url;
    }
}
