<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPemesananController extends Controller
{
public function index(Request $request)
    {
        $q = Pemesanan::query()->with(['jalur', 'user']);

        // Filter: jalur
        if ($request->filled('jalur_id')) {
            $q->where('jalur_id', (int) $request->jalur_id);
        }

        // Filter: tanggal (range)
        if ($request->filled('tanggal_dari')) {
            $q->whereDate('tanggal_pendakian', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $q->whereDate('tanggal_pendakian', '<=', $request->tanggal_sampai);
        }

        // Filter: verifikasi
        if ($request->filled('verifikasi')) {
            $q->where('status_verifikasi', $request->verifikasi);
        }

        // Filter: pembayaran
        if ($request->filled('pembayaran')) {
            $q->where('status_pembayaran', $request->pembayaran);
        }

        // Filter: pendakian
        if ($request->filled('pendakian')) {
            $q->where('status_pendakian', $request->pendakian);
        }

        $items = $q->orderByDesc('id')->paginate(10)->withQueryString();

        // Untuk dropdown jalur
        $jalurs = Jalur::query()
            ->orderBy('nama_jalur')
            ->get(['id', 'nama_jalur', 'status']);

        return view('admin.pemesanan.index', compact('items', 'jalurs'));
    }

    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load(['jalur', 'user', 'pendakis']);
        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    public function approve(Request $request, Pemesanan $pemesanan)
    {
        if ($pemesanan->metode_pembayaran !== 'online_tf') {
            return back()->with('error', 'Approve hanya untuk pembayaran transfer.');
        }

        if (!($pemesanan->status_pembayaran === 'submitted' && $pemesanan->status_verifikasi === 'pending')) {
            return back()->with('error', 'Status tidak valid untuk approve.');
        }

        $kode = $pemesanan->kode_booking ?: $this->generateKode();

        $pemesanan->update([
            'status_verifikasi' => 'approved',
            'status_pembayaran' => 'paid',
            'kode_booking' => $kode,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'reject_reason' => null,
        ]);

        return back()->with('success', 'Pembayaran disetujui. Kode booking aktif.');
    }

    public function reject(Request $request, Pemesanan $pemesanan)
    {
        $data = $request->validate([
            'reject_reason' => ['required', 'string', 'max:500'],
        ]);

        $pemesanan->update([
            'status_verifikasi' => 'rejected',
            'status_pembayaran' => 'unpaid',
            'reject_reason' => $data['reject_reason'],
            'approved_by' => null,
            'approved_at' => null,
            'kode_booking' => null,
        ]);

        return back()->with('success', 'Pemesanan ditolak.');
    }

    private function generateKode(): string
    {
        do {
            $kode = 'BK-' . strtoupper(Str::random(8));
        } while (Pemesanan::where('kode_booking', $kode)->exists());

        return $kode;
    }
}
