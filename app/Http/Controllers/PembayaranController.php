<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function form(Request $request, Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== $request->user()->id) abort(403);

        if ($pemesanan->metode_pembayaran !== 'online_tf') {
            return redirect()->route('pemesanan.show', $pemesanan->id)
                ->with('error', 'Pemesanan ini bukan pembayaran transfer.');
        }

        return view('pemesanan.bayar', compact('pemesanan'));
    }

    public function submit(Request $request, Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== $request->user()->id) abort(403);

        if ($pemesanan->metode_pembayaran !== 'online_tf') {
            return redirect()->route('pemesanan.show', $pemesanan->id);
        }

        $data = $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($pemesanan->bukti_bayar_path) {
            Storage::disk('public')->delete($pemesanan->bukti_bayar_path);
        }

        $path = $data['bukti']->store('bukti_pembayaran', 'public');

        $pemesanan->update([
            'bukti_bayar_path' => $path,
            'bukti_bayar_uploaded_at' => now(),
            'status_pembayaran' => 'submitted',
            'status_verifikasi' => 'pending',
            'reject_reason' => null,
        ]);

        return redirect()->route('pemesanan.show', $pemesanan->id)
            ->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi admin.');
    }
}
