<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'email',
        'nomor_hp',
        'alamat',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function hewan()
    {
        return $this->hasMany(Hewan::class);
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}