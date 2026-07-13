<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi';

    protected $fillable = [
        'kode_reservasi',
        'user_id',
        'hewan_id',
        'layanan_id',
        'tanggal_reservasi',
        'jam_reservasi',
        'total_biaya',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_reservasi' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hewan()
    {
        return $this->belongsTo(Hewan::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
    
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}