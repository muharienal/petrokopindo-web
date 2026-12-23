<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Jawaban khusus Asisten PCS yang ditulis lewat CMS. */
class AssistantTopic extends Model
{
    public const ACTIONS = [
        'jawab' => 'Jawab saja',
        'kontak' => 'Jawab dan tampilkan kontak',
        'penawaran' => 'Mulai permintaan penawaran',
        'lowongan' => 'Tampilkan lowongan yang dibuka',
        'lapor' => 'Mulai laporan pelanggaran',
        'lacak' => 'Lacak laporan pelanggaran',
    ];

    protected $guarded = ['id'];

    protected $casts = ['is_published' => 'boolean'];

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort')->orderBy('id');
    }
}
