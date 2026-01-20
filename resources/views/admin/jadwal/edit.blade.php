@extends('layouts.app')
@section('title', 'Edit Jadwal')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-3">Edit Jadwal</h4>

            <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id) }}" class="row g-3">
                @csrf @method('PUT')
                <div class="col-md-6">
                    <label class="form-label">Gunung</label>
                    <select name="gunung_id" class="form-select" required>
                        @foreach ($gunungs as $g)
                            <option value="{{ $g->id }}" @selected($g->id === $jadwal->gunung_id)>{{ $g->nama_gunung }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jalur</label>
                    <input type="text" name="jalur" class="form-control" required
                        value="{{ old('jalur', $jadwal->jalur) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required
                        value="{{ old('tanggal', $jadwal->tanggal->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kuota</label>
                    <input type="number" name="kuota" class="form-control" required
                        value="{{ old('kuota', $jadwal->kuota) }}">
                </div>
                <div class="col-12 d-flex justify-content-between">
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary">← Kembali</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
