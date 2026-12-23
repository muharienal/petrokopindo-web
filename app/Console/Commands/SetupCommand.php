<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SetupCommand extends Command
{
    protected $signature = 'app:setup {--fresh : Hapus semua data lalu isi ulang dari awal}';

    protected $description = 'Menyiapkan database, isi website, dan akun CMS pertama';

    public function handle(): int
    {
        if (config('database.default') === 'sqlite' && ! is_file($file = config('database.connections.sqlite.database')) && $file !== ':memory:') {
            touch($file);
        }

        if ($this->option('fresh')) {
            if (! $this->confirm('Semua data (artikel, pesan masuk, akun) akan dihapus. Lanjutkan?')) {
                return self::FAILURE;
            }
            $this->call('migrate:fresh', ['--force' => true]);
        } else {
            $this->call('migrate', ['--force' => true]);
        }

        if (Page::exists()) {
            $this->info('Isi website sudah ada, tidak diubah.');
        } else {
            $this->call('db:seed', ['--force' => true]);
        }

        $this->call('app:thumbs');

        $rows = [];
        foreach (['admin' => ['Administrator', 'admin@petrokopindo.com'], 'auditor' => ['Auditor Internal', 'auditor@petrokopindo.com']] as $role => [$name, $email]) {
            if (! User::where('role', $role)->exists()) {
                $password = Str::password(14, symbols: false);
                User::create(compact('name', 'email', 'password', 'role'));
                $rows[] = [User::ROLES[$role], $email, $password];
            }
        }

        if ($rows) {
            $this->newLine();
            $this->warn('Catat akun ini sekarang. Password tidak akan ditampilkan lagi.');
            $this->table(['Peran', 'Email', 'Password'], $rows);
        }
        $this->info('Siap. Jalankan: php artisan serve');

        return self::SUCCESS;
    }
}
