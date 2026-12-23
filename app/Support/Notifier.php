<?php

namespace App\Support;

use Illuminate\Support\Facades\Mail;
use Throwable;

class Notifier
{
    /** Kegagalan email tidak boleh menggagalkan formulir: data sudah aman di CMS. */
    public static function send(?string $to, string $subject, array $lines): void
    {
        if (! $to) {
            return;
        }

        try {
            Mail::raw(implode("\n", array_filter($lines, fn ($l) => $l !== null)), fn ($m) => $m->to($to)->subject($subject));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
