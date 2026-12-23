<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLES = [
        'admin' => 'Administrator',
        'editor' => 'Editor konten',
        'auditor' => 'Auditor internal (khusus WBS)',
    ];

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];

    protected $attributes = ['role' => 'editor', 'is_active' => true];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean', 'email_verified_at' => 'datetime'];
    }
}
