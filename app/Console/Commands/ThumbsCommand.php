<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Support\Thumbs;
use Illuminate\Console\Command;

class ThumbsCommand extends Command
{
    protected $signature = 'app:thumbs';

    protected $description = 'Membuat versi kecil semua gambar supaya halaman lebih ringan';

    public function handle(): int
    {
        $this->line('Menyiapkan versi kecil gambar...');
        $made = 0;
        $this->withProgressBar(Media::pluck('path'), function ($path) use (&$made) {
            $made += Thumbs::make($path);
        });
        $this->newLine();
        $this->info("$made file dibuat.");

        return self::SUCCESS;
    }
}
