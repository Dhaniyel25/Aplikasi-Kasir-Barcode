<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'active'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'active' => 'boolean',
    ];

    /** Peran selain "kasir" (termasuk "superadmin" lama) dianggap admin. */
    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function roleLabel(): string
    {
        return $this->isKasir() ? 'Kasir' : 'Admin';
    }
}
