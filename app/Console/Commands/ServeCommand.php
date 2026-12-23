<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ServeCommand as BaseServeCommand;
use Symfony\Component\Console\Attribute\AsCommand;

/**
 * "php artisan serve" dengan OPcache.
 * Tanpa OPcache, PHP membaca dan menyusun ulang ratusan berkas Laravel di setiap permintaan.
 * php.ini tidak diubah: pengaturannya hanya berlaku untuk server ini.
 */
#[AsCommand(name: 'serve')]
class ServeCommand extends BaseServeCommand
{
    protected function serverCommand()
    {
        [$php, $rest] = [parent::serverCommand()[0], array_slice(parent::serverCommand(), 1)];

        return [$php, ...$this->opcache(), ...$rest];
    }

    private function opcache(): array
    {
        $load = [];
        if (! extension_loaded('Zend OPcache')) {
            $dir = (string) ini_get('extension_dir');
            $name = PHP_OS_FAMILY === 'Windows' ? 'php_opcache.dll' : 'opcache.so';
            $file = collect([$dir, dirname(PHP_BINARY).'/'.$dir, dirname(PHP_BINARY).'/ext'])->map(fn ($d) => $d.'/'.$name)->first(fn ($f) => is_file($f));
            if (! $file) {
                $this->components->warn("OPcache tidak ditemukan ($name), jadi halaman akan terasa lebih lambat.");

                return [];
            }
            $load = ['-d', 'zend_extension='.str_replace('\\', '/', realpath($file))];
        }

        // Perubahan kode tetap terbaca: berkas diperiksa ulang setiap 2 detik
        $settings = [
            'opcache.enable' => 1, 'opcache.memory_consumption' => 192, 'opcache.interned_strings_buffer' => 16, 'opcache.max_accelerated_files' => 20000,
            'opcache.validate_timestamps' => 1, 'opcache.revalidate_freq' => 2, 'opcache.cache_id' => 'pcs-'.$this->port(),
            'realpath_cache_size' => '4096K', 'realpath_cache_ttl' => 600,
        ];

        return [...$load, ...collect($settings)->flatMap(fn ($v, $k) => ['-d', "$k=$v"])->all()];
    }
}
