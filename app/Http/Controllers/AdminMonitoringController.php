<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class AdminMonitoringController extends Controller
{
    public function index()
    {
        $items = Pemesanan::with(['jalur', 'user'])
            ->where('status_pendakian', 'sedang_mendaki')
            ->orderBy('checkin_at')
            ->get();

        return view('admin.monitoring.index', compact('items'));
    }

    public function markKembali(Request $request, Pemesanan $pemesanan)
    {
        if ($pemesanan->status_pendakian !== 'sedang_mendaki') {
            return back()->with('error', 'Tidak bisa diproses. Status saat ini: ' . $pemesanan->status_pendakian);
        }

        $pemesanan->update([
            'status_pendakian' => 'sudah_kembali',
            'checkout_by' => $request->user()->id,
            'checkout_at' => now(),
        ]);

        return back()->with('success', 'Berhasil ditandai SUDAH KEMBALI.');
    }
}
