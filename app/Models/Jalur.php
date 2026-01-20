<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jalur extends Model
{
    protected $fillable = ['nama_jalur', 'deskripsi', 'status', 'harga'];

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }
}
