<?php

namespace App\Http\Controllers;

use App\Models\Gunung;
use App\Models\JadwalPendakian;
use Illuminate\Http\Request;

class AdminJadwalController extends Controller
{
    public function index()
    {
        $jadwals = JadwalPendakian::with('gunung')->orderByDesc('tanggal')->get();
        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $gunungs = Gunung::orderBy('nama_gunung')->get();
        return view('admin.jadwal.create', compact('gunungs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gunung_id' => ['required', 'exists:gunungs,id'],
            'jalur' => ['required', 'string', 'max:120'],
            'tanggal' => ['required', 'date'],
            'kuota' => ['required', 'integer', 'min:0'],
        ]);

        JadwalPendakian::create($data);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal ditambahkan.');
    }

    public function edit(JadwalPendakian $jadwal)
    {
        $gunungs = Gunung::orderBy('nama_gunung')->get();
        return view('admin.jadwal.edit', compact('jadwal', 'gunungs'));
    }

    public function update(Request $request, JadwalPendakian $jadwal)
    {
        $data = $request->validate([
            'gunung_id' => ['required', 'exists:gunungs,id'],
            'jalur' => ['required', 'string', 'max:120'],
            'tanggal' => ['required', 'date'],
            'kuota' => ['required', 'integer', 'min:0'],
        ]);

        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal diupdate.');
    }

    public function destroy(JadwalPendakian $jadwal)
    {
        $jadwal->delete();
        return back()->with('success', 'Jadwal dihapus.');
    }
}
