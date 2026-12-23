<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Pertanyaan yang belum bisa dijawab asisten, supaya jawabannya bisa ditambahkan di CMS. */
class AssistantQuestion extends Model
{
    private const LIMIT = 2000;

    protected $guarded = ['id'];

    public static function note(string $question): void
    {
        // Email dan deretan angka panjang disamarkan: bisa jadi data pribadi pengunjung.
        $clean = preg_replace(['/\S+@\S+/u', '/\+?\d[\d\s().-]{6,}\d/u'], ['[email]', '[nomor]'], $question);
        $clean = Str::limit(trim(preg_replace('/\s+/u', ' ', $clean)), 290, '');
        $key = sha1(mb_strtolower($clean));

        if (static::where('fingerprint', $key)->increment('hits') === 0 && static::count() < self::LIMIT) {
            static::insertOrIgnore(['fingerprint' => $key, 'question' => $clean, 'hits' => 1, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
