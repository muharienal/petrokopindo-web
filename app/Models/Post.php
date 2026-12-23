<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_published' => 'boolean', 'published_at' => 'datetime'];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Artikel dengan tanggal terbit di masa depan otomatis terjadwal. */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->where('published_at', '<=', now());
    }

    public function isLive(): bool
    {
        return $this->is_published && $this->published_at?->isPast();
    }

    public function getUrlAttribute(): string
    {
        return '/'.$this->slug;
    }

    public function getReadingMinutesAttribute(): int
    {
        return max(1, (int) round(str_word_count(strip_tags((string) $this->body)) / 200));
    }
}
