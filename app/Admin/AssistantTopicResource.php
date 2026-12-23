<?php

namespace App\Admin;

use App\Models\AssistantTopic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AssistantTopicResource extends Resource
{
    public string $key = 'asisten';

    public string $label = 'Jawaban asisten';

    public string $singular = 'jawaban';

    public string $model = AssistantTopic::class;

    public array $search = ['title', 'keywords', 'answer'];

    public ?string $intro = 'Asisten PCS sudah bisa menjawab dari isi halaman, katalog, dan artikel. Tambahkan jawaban di sini untuk hal yang belum ada di website.';

    public function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort')->orderBy('id');
    }

    public function columns(): array
    {
        return ['Topik' => 'title', 'Tindakan' => fn ($t) => AssistantTopic::ACTIONS[$t->action] ?? $t->action, 'Status' => 'is_published'];
    }

    public function fields(?Model $record): array
    {
        return [
            Field::make('text', 'title', 'Topik')->required(),
            Field::make('textarea', 'keywords', 'Kata kunci')->required()->help('Pisahkan dengan koma. Contoh: jam buka, jam kerja, buka hari sabtu. Tidak perlu menulis semua variasi kata.'),
            Field::make('textarea', 'answer', 'Jawaban')->required()->help('Awali baris dengan • untuk daftar. Bisa memakai {alamat}, {telepon}, {email}, dan {jam} dari Pengaturan.'),
            Field::make('text', 'link_label', 'Teks tautan'),
            Field::make('text', 'link_url', 'Alamat tautan')->rules('regex:~^(/|https://)~')->help('Contoh: /legalitas-pcs'),
            Field::make('textarea', 'suggestions', 'Saran pertanyaan berikutnya')->help('Satu saran per baris.'),
            Field::make('select', 'action', 'Tindakan')->side()->required()->options(AssistantTopic::ACTIONS)->default('jawab'),
            Field::make('toggle', 'is_published', 'Aktif')->side()->default(true),
            Field::make('number', 'sort', 'Urutan')->side(),
        ];
    }
}
