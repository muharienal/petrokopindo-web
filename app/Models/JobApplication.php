<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    public const STATUSES = ['baru' => 'Baru', 'ditinjau' => 'Ditinjau', 'wawancara' => 'Wawancara', 'diterima' => 'Diterima', 'ditolak' => 'Tidak lanjut'];

    protected $guarded = ['id'];
}
