<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hewan extends Model
{
    use HasFactory;

    protected $table = 'hewan';

    protected $fillable = [
        'user_id',
        'nama_hewan',
        'jenis_hewan',
        'ras_hewan',
        'jenis_kelamin',
        'umur',
        'catatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }
}