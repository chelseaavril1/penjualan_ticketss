<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use Illuminate\Http\Request;

class AdminJalurController extends Controller
{
    public function index()
    {
        $jalurs = Jalur::orderBy('nama_jalur')->get();
        return view('admin.jalur.index', compact('jalurs'));
    }

    public function create()
    {
        return view('admin.jalur.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_jalur' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:open,closed'],
            'harga' => ['required', 'integer', 'min:0'],
        ]);

        Jalur::create($data);
        return redirect()->route('admin.jalur.index')->with('success', 'Jalur ditambahkan.');
    }

    public function edit(Jalur $jalur)
    {
        return view('admin.jalur.edit', compact('jalur'));
    }

    public function update(Request $request, Jalur $jalur)
    {
        $data = $request->validate([
            'nama_jalur' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:open,closed'],
            'harga' => ['required', 'integer', 'min:0'],
        ]);

        $jalur->update($data);
        return redirect()->route('admin.jalur.index')->with('success', 'Jalur diupdate.');
    }

    public function destroy(Jalur $jalur)
    {
        $jalur->delete();
        return back()->with('success', 'Jalur dihapus.');
    }

    public function show(Jalur $jalur)
    {
        return redirect()->route('admin.jalur.edit', $jalur->id);
    }
}
