<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'sections' => 'array',
        'data' => 'array',
        'cta' => 'array',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeOfType(Builder $query, string $type): void
    {
        $query->where('type', $type)->orderBy('sort')->orderBy('title');
    }

    public function getUrlAttribute(): string
    {
        return '/'.ltrim($this->path, '/');
    }

    public function getImageAttribute(): ?string
    {
        return $this->card_image ?: $this->hero_image;
    }
}
