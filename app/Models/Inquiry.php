<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    public const STATUSES = ['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'];

    protected $guarded = ['id'];
}
