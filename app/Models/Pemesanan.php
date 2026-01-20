<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $fillable = [
        'user_id',
        'jalur_id',
        'tanggal_pendakian',
        'jumlah_anggota',
        'nama_ketua',
        'harga_satuan',
        'total_bayar',
        'metode_pembayaran',
        'status_pembayaran',
        'status_verifikasi',
        'status_pendakian',
        'bukti_bayar_path',
        'bukti_bayar_uploaded_at',
        'kode_booking',
        'approved_by',
        'approved_at',
        'reject_reason',
        'checkin_by',
        'checkin_at',
        'checkout_by',
        'checkout_at',
    ];

    protected $casts = [
        'tanggal_pendakian' => 'date',
        'bukti_bayar_uploaded_at' => 'datetime',
        'approved_at' => 'datetime',
        'checkin_at' => 'datetime',
        'checkout_at' => 'datetime',
    ];

    public function jalur()
    {
        return $this->belongsTo(Jalur::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pendakis()
    {
        return $this->belongsToMany(Pendaki::class, 'pemesanan_pendaki')
            ->withPivot(['peran', 'ktp_path'])
            ->withTimestamps();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    public function checkinUser()
    {
        return $this->belongsTo(User::class, 'checkin_by');
    }
    public function checkoutUser()
    {
        return $this->belongsTo(User::class, 'checkout_by');
    }
}
