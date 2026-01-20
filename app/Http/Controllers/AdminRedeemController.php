<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class AdminRedeemController extends Controller
{
    public function form()
    {
        return view('admin.redeem.form');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'kode_booking' => ['required', 'string', 'max:32'],
            'mark_paid' => ['nullable', 'boolean'],
        ]);

        $p = Pemesanan::with(['jalur', 'user', 'pendakis'])
            ->where('kode_booking', $data['kode_booking'])
            ->first();

        if (!$p) return back()->with('error', 'Kode booking tidak ditemukan.');

        if ($p->status_verifikasi !== 'approved') {
            return back()->with('error', 'Kode tidak valid. Status verifikasi: ' . $p->status_verifikasi);
        }

        if ($p->status_pendakian !== 'belum_naik') {
            return back()->with('error', 'Kode sudah dipakai / status pendakian: ' . $p->status_pendakian);
        }

        // offline: bisa tandai sudah bayar saat redeem
        if ($p->metode_pembayaran === 'offline_basecamp' && $p->status_pembayaran !== 'paid') {
            if ($request->boolean('mark_paid')) {
                $p->status_pembayaran = 'paid';
            }
        }

        $p->status_pendakian = 'sedang_mendaki';
        $p->checkin_by = $request->user()->id;
        $p->checkin_at = now();
        $p->save();

        return redirect()->route('admin.pemesanan.show', $p->id)
            ->with('success', 'Redeem sukses. Status: SEDANG MENDAKI.');
    }
}
