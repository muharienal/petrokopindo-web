<?php

namespace App\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    public string $key = 'pengguna';

    public string $label = 'Pengguna';

    public string $singular = 'pengguna';

    public string $ability = 'manage';

    public string $model = User::class;

    public array $search = ['name', 'email'];

    public function columns(): array
    {
        return ['Nama' => 'name', 'Email' => 'email', 'Peran' => fn ($u) => User::ROLES[$u->role] ?? $u->role, 'Status' => fn ($u) => $u->is_active ? 'Aktif' : 'Nonaktif'];
    }

    public function fields(?Model $record): array
    {
        $password = Field::make('password', 'password', $record?->exists ? 'Ganti password' : 'Password')->rules(Password::min(10)->letters()->numbers());

        return [
            Field::make('text', 'name', 'Nama')->required(),
            Field::make('email', 'email', 'Email')->required(),
            $record?->exists ? $password->help('Kosongkan kalau tidak diganti.') : $password->required()->help('Minimal 10 karakter, berisi huruf dan angka.'),
            Field::make('select', 'role', 'Peran')->options(User::ROLES)->side()->required(),
            Field::make('toggle', 'is_active', 'Boleh masuk')->side()->default(true),
        ];
    }

    public function rules(?Model $record): array
    {
        // Mencegah admin mengunci dirinya sendiri keluar dari CMS.
        $self = $record && $record->id === auth()->id();

        return [
            'email' => [Rule::unique('users', 'email')->ignore($record?->id)],
            'role' => [fn ($attr, $value, $fail) => $self && $value !== $record->role ? $fail('Anda tidak bisa mengubah peran akun sendiri.') : null],
            'is_active' => [fn ($attr, $value, $fail) => $self && ! $value ? $fail('Anda tidak bisa menonaktifkan akun sendiri.') : null],
        ];
    }

    public function fill(Model $record, array $values): void
    {
        if (blank($values['password'] ?? null)) {
            unset($values['password']);
        } else {
            $record->setRememberToken(null);
        }
        parent::fill($record, $values);
    }

    public function canDelete(Model $record): bool
    {
        return $record->id !== auth()->id();
    }
}
