<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use App\Models\Pendaki;
use App\Models\Pemesanan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    private function key(): string
    {
        return 'booking_form';
    }

    public function syarat()
    {
        return view('booking.syarat');
    }

    public function form()
    {
        $jalurs = Jalur::orderBy('nama_jalur')->get();
        $flow = session($this->key(), []);
        return view('booking.form', compact('jalurs', 'flow'));
    }

    public function postForm(Request $request)
    {
        $data = $request->validate([
            'jalur_id' => ['required', 'integer', 'exists:jalurs,id'],
            'tanggal_pendakian' => ['required', 'date', 'after_or_equal:today'],
            'jumlah_anggota' => ['required', 'integer', 'min:1', 'max:50'],
            'metode_pembayaran' => ['required', 'in:online_tf,offline_basecamp'],
        ]);

        $jalur = Jalur::findOrFail($data['jalur_id']);
        if ($jalur->status !== 'open') {
            return back()->withErrors(['jalur_id' => 'Jalur sedang ditutup.'])->withInput();
        }

        session([$this->key() => $data]);

        return redirect()->route('booking.pendaki');
    }

    public function pendaki()
    {
        $flow = session($this->key());
        if (!$flow) return redirect()->route('booking.form')->with('error', 'Isi form booking dulu.');

        $jalur = Jalur::findOrFail($flow['jalur_id']);
        $jumlah = (int) $flow['jumlah_anggota'];

        return view('booking.pendaki', compact('flow', 'jalur', 'jumlah'));
    }

    public function store(Request $request)
    {
        $flow = session($this->key());
        if (!$flow) return redirect()->route('booking.form');

        $jalur = Jalur::findOrFail($flow['jalur_id']);
        if ($jalur->status !== 'open') {
            return redirect()->route('booking.form')->with('error', 'Jalur ditutup. Pilih jalur lain.');
        }

        $jumlah = (int) $flow['jumlah_anggota'];

        $request->validate([
            'pendaki' => ['required', 'array', 'size:' . $jumlah],
            'pendaki.*.nama' => ['required', 'string', 'max:150'],
            'pendaki.*.nik'  => ['required', 'string', 'max:40', 'distinct'],
            'pendaki.*.ktp'  => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $tanggal = $flow['tanggal_pendakian'];
        $metode = $flow['metode_pembayaran'];

        $pemesanan = DB::transaction(function () use ($request, $jalur, $jumlah, $tanggal, $metode) {
            $harga = (int) $jalur->harga;
            $total = $harga * $jumlah;

            $kode = null;
            $statusVerif = 'pending';

            // Offline: kode langsung aktif (biar cepat di basecamp)
            if ($metode === 'offline_basecamp') {
                $statusVerif = 'approved';
                $kode = $this->generateKodeBooking();
            }

            $ketuaNama = $request->input('pendaki.0.nama');

            $p = Pemesanan::create([
                'user_id' => Auth::id(),
                'jalur_id' => $jalur->id,
                'tanggal_pendakian' => $tanggal,
                'jumlah_anggota' => $jumlah,
                'nama_ketua' => $ketuaNama,
                'harga_satuan' => $harga,
                'total_bayar' => $total,

                'metode_pembayaran' => $metode,
                'status_pembayaran' => 'unpaid',
                'status_verifikasi' => $statusVerif,
                'status_pendakian' => 'belum_naik',

                'kode_booking' => $kode,
                'approved_at' => $metode === 'offline_basecamp' ? now() : null,
            ]);

            foreach ($request->pendaki as $idx => $row) {
                $nik = trim($row['nik']);
                $nama = trim($row['nama']);

                // NIK unik di master; kalau sudah ada, tetap boleh booking lagi
                $pendaki = Pendaki::firstOrCreate(
                    ['nik' => $nik],
                    ['nama' => $nama]
                );

                // update nama jika berubah
                if ($pendaki->nama !== $nama) {
                    $pendaki->nama = $nama;
                    $pendaki->save();
                }

                $file = $row['ktp'];
                $safeNik = preg_replace('/[^0-9A-Za-z_\-]/', '', $nik);
                $path = $file->store('ktp/' . $safeNik, 'public');

                $p->pendakis()->attach($pendaki->id, [
                    'peran' => $idx === 0 ? 'ketua' : 'anggota',
                    'ktp_path' => $path,
                ]);
            }

            return $p;
        });

        session()->forget($this->key());

        return redirect()->route('pemesanan.show', $pemesanan->id)
            ->with('success', 'Booking berhasil dibuat.');
    }

    private function generateKodeBooking(): string
    {
        do {
            $kode = 'BK-' . strtoupper(Str::random(8));
        } while (Pemesanan::where('kode_booking', $kode)->exists());

        return $kode;
    }
}
