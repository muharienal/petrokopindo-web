<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_published' => 'boolean', 'deadline' => 'date'];

    /** Lowongan tutup sendiri setelah tenggatnya lewat. */
    public function scopeOpen(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', today()));
    }

    public function getUrlAttribute(): string
    {
        return '/karir/'.$this->slug;
    }
}
