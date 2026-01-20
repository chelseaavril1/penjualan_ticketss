<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaki extends Model
{
    protected $fillable = ['nik', 'nama', 'no_hp'];

    public function pemesanans()
    {
        return $this->belongsToMany(Pemesanan::class, 'pemesanan_pendaki')
            ->withPivot(['peran', 'ktp_path'])
            ->withTimestamps();
    }
}
