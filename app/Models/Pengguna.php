<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama_lengkap',
        'username',
        'password_hash',
        'peran',
        'sub_peran',
        'status_aktif',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }

    public function isCustomer(): bool
    {
        return in_array($this->peran, ['customer', 'Pelanggan'], true);
    }

    public function hasRole(array $roles): bool
    {
        return in_array($this->peran, $roles, true);
    }
}
