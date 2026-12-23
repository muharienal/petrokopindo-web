<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MoveDatabaseCommand extends Command
{
    protected $signature = 'app:pindah-database
        {--database=petrokopindo : Nama database tujuan, dibuat otomatis kalau belum ada}
        {--host=127.0.0.1} {--port=3306} {--username=root}
        {--password= : Kosongkan untuk ditanya}
        {--timpa : Hapus isi database tujuan lebih dulu}';

    protected $description = 'Memindahkan seluruh data dari SQLite ke MariaDB atau MySQL, lalu mengubah .env';

    private const TARGET = 'mariadb';

    public function handle(): int
    {
        if (config('database.default') !== 'sqlite') {
            $this->info('Situs sudah memakai '.config('database.default').'. Tidak ada yang dipindahkan.');

            return self::SUCCESS;
        }
        if (! extension_loaded('pdo_mysql')) {
            $this->error('Ekstensi pdo_mysql belum aktif. Hapus tanda ; di depan "extension=pdo_mysql" pada php.ini ('.php_ini_loaded_file().'), lalu ulangi.');

            return self::FAILURE;
        }
        $name = (string) $this->option('database');
        if (! preg_match('/^[A-Za-z0-9_-]{1,64}$/', $name)) {
            $this->error('Nama database hanya boleh berisi huruf, angka, - dan _.');

            return self::FAILURE;
        }
        $password = $this->option('password') ?? (string) $this->secret('Password database '.$this->option('username').' (tekan Enter kalau kosong)');
        $access = ['host' => $this->option('host'), 'port' => $this->option('port'), 'username' => $this->option('username'), 'password' => $password];
        config(['database.connections.'.self::TARGET => ['database' => null, 'unix_socket' => ''] + $access + config('database.connections.'.self::TARGET)]);

        try {
            DB::connection(self::TARGET)->statement("create database if not exists `$name` character set utf8mb4 collate utf8mb4_unicode_ci");
        } catch (Throwable $e) {
            $this->error('Tidak bisa masuk ke server database: '.$e->getMessage());
            $this->line('Pastikan MySQL/MariaDB sedang berjalan serta nama pengguna dan passwordnya benar.');

            return self::FAILURE;
        }
        config(['database.connections.'.self::TARGET.'.database' => $name]);
        DB::purge(self::TARGET);

        $filled = Schema::connection(self::TARGET)->getTableListing($name, false);
        if ($filled && ! $this->option('timpa')) {
            $this->error("Database $name sudah berisi ".count($filled).' tabel. Tidak ada yang diubah.');
            $this->line('Pakai nama lain dengan --database=nama, atau tambahkan --timpa untuk menghapus isinya.');

            return self::FAILURE;
        }
        if ($filled && ! $this->confirm("Semua tabel di database $name akan dihapus. Lanjutkan?")) {
            return self::FAILURE;
        }

        $this->call('migrate', ['--force' => true]);
        $this->call($filled ? 'migrate:fresh' : 'migrate', ['--database' => self::TARGET, '--force' => true]);

        $source = DB::connection('sqlite');
        $target = DB::connection(self::TARGET);
        $tables = array_diff(Schema::connection('sqlite')->getTableListing(null, false), ['migrations', 'sqlite_sequence']);
        $rows = [];

        Schema::connection(self::TARGET)->disableForeignKeyConstraints();
        try {
            $target->transaction(function () use ($source, $target, $tables, &$rows) {
                foreach ($tables as $table) {
                    if (! Schema::connection(self::TARGET)->hasTable($table)) {
                        continue;
                    }
                    foreach ($source->table($table)->get()->map(fn ($r) => (array) $r)->chunk(100) as $chunk) {
                        $target->table($table)->insert($chunk->values()->all());
                    }
                    [$from, $to] = [$source->table($table)->count(), $target->table($table)->count()];
                    if ($from !== $to) {
                        throw new \RuntimeException("Jumlah baris $table berbeda: $from dan $to.");
                    }
                    $rows[] = [$table, $to];
                }
            });
        } catch (Throwable $e) {
            $this->error('Pemindahan dibatalkan: '.$e->getMessage());
            $this->line('Situs tetap memakai SQLite dan datanya utuh. Setelah diperbaiki, ulangi dengan --timpa.');

            return self::FAILURE;
        } finally {
            Schema::connection(self::TARGET)->enableForeignKeyConstraints();
        }

        $this->env(['DB_CONNECTION' => self::TARGET, 'DB_HOST' => $access['host'], 'DB_PORT' => $access['port'], 'DB_DATABASE' => $name, 'DB_USERNAME' => $access['username'], 'DB_PASSWORD' => $password]);
        $this->callSilently('config:clear');

        $this->table(['Tabel', 'Baris'], $rows);
        $this->info("Selesai. Situs sekarang memakai database $name. Berkas SQLite lama tetap ada sebagai cadangan.");
        $this->line('Kalau php artisan serve sedang berjalan, hentikan lalu jalankan lagi.');

        return self::SUCCESS;
    }

    private function env(array $values): void
    {
        $file = $this->laravel->environmentFilePath();
        $lines = preg_split('/\R/', (string) file_get_contents($file));
        // Baris lama, termasuk yang masih berupa komentar, diganti satu blok baru
        $at = null;
        foreach ($lines as $i => $line) {
            if (preg_match('/^\s*#?\s*('.implode('|', array_keys($values)).')\s*=/', $line)) {
                $at ??= $i;
                unset($lines[$i]);
            }
        }
        $block = [];
        foreach ($values as $key => $value) {
            $block[] = $key.'='.(preg_match('/^[\w.\-]*$/', (string) $value) ? $value : '"'.addcslashes((string) $value, '"\\$').'"');
        }
        $before = array_filter($lines, fn ($i) => $at !== null && $i < $at, ARRAY_FILTER_USE_KEY);
        $after = array_diff_key($lines, $before);
        file_put_contents($file, implode("\n", $at === null ? [...$lines, ...$block, ''] : [...$before, ...$block, ...$after]), LOCK_EX);
    }
}
