@extends('layouts.app')
@section('title', 'Admin - Jadwal')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Data Jadwal</h4>
                <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">Tambah</a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Gunung</th>
                            <th>Tanggal</th>
                            <th>Jalur</th>
                            <th>Kuota</th>
                            <th style="width:200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwals as $j)
                            <tr>
                                <td>{{ $j->gunung->nama_gunung }}</td>
                                <td>{{ $j->tanggal->format('d M Y') }}</td>
                                <td>{{ $j->jalur }}</td>
                                <td>{{ $j->kuota }}</td>
                                <td class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('admin.jadwal.edit', $j->id) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.jadwal.destroy', $j->id) }}"
                                        onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">← Dashboard</a>
        </div>
    </div>
@endsection
