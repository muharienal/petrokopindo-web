<?php

namespace App\Admin;

use App\Models\AssistantQuestion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AssistantQuestionResource extends Resource
{
    public string $key = 'pertanyaan';

    public string $label = 'Belum terjawab';

    public string $singular = 'pertanyaan';

    public string $model = AssistantQuestion::class;

    public array $search = ['question'];

    public bool $canCreate = false;

    public ?string $intro = 'Pertanyaan pengunjung yang belum bisa dijawab HaloPCS. Tambahkan jawabannya di menu Jawaban HaloPCS, lalu hapus dari daftar ini.';

    public function title(Model $record): string
    {
        return $record->question;
    }

    public function ordered(Builder $query): Builder
    {
        return $query->orderByDesc('hits')->latest('updated_at');
    }

    public function columns(): array
    {
        return ['Pertanyaan' => 'question', 'Ditanyakan' => fn ($q) => $q->hits.' kali'];
    }

    public function fields(?Model $record): array
    {
        return [Field::make('text', 'question', 'Pertanyaan')->required()];
    }
}
