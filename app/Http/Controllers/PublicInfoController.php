<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use App\Models\Pemesanan;

class PublicInfoController extends Controller
{
    public function jalurIndex()
    {
        $jalurs = Jalur::orderBy('nama_jalur')->get();
        return view('public.jalur_index', compact('jalurs'));
    }

    public function hariIni()
    {
        $tanggal = now()->toDateString();

        $totalPendaki = Pemesanan::whereDate('tanggal_pendakian', $tanggal)
            ->whereIn('status_pendakian', ['sedang_mendaki', 'sudah_kembali'])
            ->sum('jumlah_anggota');

        $list = Pemesanan::with('jalur')
            ->whereDate('tanggal_pendakian', $tanggal)
            ->whereIn('status_pendakian', ['sedang_mendaki', 'sudah_kembali'])
            ->orderByDesc('id')
            ->get();

        return view('public.hari_ini', compact('tanggal', 'totalPendaki', 'list'));
    }
}
