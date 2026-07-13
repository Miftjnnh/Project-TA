<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';

    protected $fillable = [
        'nama_layanan',
        'kategori_layanan',
        'deskripsi',
        'harga',
        'durasi_menit',
        'gambar',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }
}