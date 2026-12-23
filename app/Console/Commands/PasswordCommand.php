<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class PasswordCommand extends Command
{
    protected $signature = 'app:password {email}';

    protected $description = 'Membuat password baru untuk akun CMS';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        if (! $user) {
            $this->error('Email tidak ditemukan. Akun yang ada: '.User::pluck('email')->join(', '));

            return self::FAILURE;
        }

        $password = Str::password(14, symbols: false);
        $user->forceFill(['password' => $password, 'is_active' => true, 'remember_token' => null])->save();
        $this->info("Password baru untuk {$user->email}: {$password}");

        return self::SUCCESS;
    }
}
