<?php

namespace App\Models;

use App\Support\Tr;
use Illuminate\Database\Eloquent\Model;

/** Padanan teks Indonesia dalam bahasa Inggris dan Mandarin. */
class Translation extends Model
{
    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saving(fn (self $t) => $t->fingerprint = self::fingerprint($t->source));
        static::saved(fn () => Tr::forget());
        static::deleted(fn () => Tr::forget());
    }

    public static function fingerprint(string $source): string
    {
        return sha1(Tr::key($source));
    }
}
