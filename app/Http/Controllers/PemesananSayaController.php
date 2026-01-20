<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananSayaController extends Controller
{
    public function index(Request $request)
    {
        $items = Pemesanan::with('jalur')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view('pemesanan.index', compact('items'));
    }

    public function show(Request $request, Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== $request->user()->id) abort(403);

        $pemesanan->load(['jalur','pendakis']);

        return view('pemesanan.show', compact('pemesanan'));
    }
}