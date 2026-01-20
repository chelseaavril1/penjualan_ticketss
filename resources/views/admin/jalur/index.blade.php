@extends('layouts.app')
@section('title', 'Admin - Jalur')

@section('content')
    <style>
        .hero-mini {
            background: linear-gradient(135deg, #0f1e64 0%, #4b67a2 100%);
            color: white;
            padding: 22px 20px;
            border-radius: 12px;
            margin-bottom: 14px;
            box-shadow: 0 10px 25px rgba(15, 30, 100, .18);
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .20);
            font-size: 13px;
            color: rgba(255, 255, 255, .92);
        }

        .card-soft {
            border: none;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 999px;
            padding: 10px 16px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(102, 126, 234, .35);
            transition: transform .2s ease, box-shadow .2s ease;
            color: #fff;
        }

        .btn-gradient:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(102, 126, 234, .5);
            color: #fff;
        }

        .badge-soft {
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 800;
            letter-spacing: .02em;
        }

        .table thead th {
            background: #f8f9fa;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .price {
            font-weight: 900;
            color: #0d6efd;
        }

        .actions .btn {
            border-radius: 999px;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">🛣️ Kelola Jalur</div>
                <div class="opacity-75">Tambah, edit, dan tutup jalur pendakian Gunung Buthak.</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <span class="pill">Admin Panel</span>
                <a href="{{ route('admin.jalur.create') }}" class="btn btn-light rounded-pill fw-semibold px-3">
                    + Tambah Jalur
                </a>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="fw-bold">Daftar Jalur</div>
                    <div class="text-muted small">Jalur CLOSED tidak muncul pada pilihan booking user.</div>
                </div>
                <div class="text-muted small">
                    Total: <b>{{ $jalurs->count() }}</b> jalur
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Jalur</th>
                            <th style="width:150px;">Status</th>
                            <th style="width:180px;">Harga / Org</th>
                            <th style="width:210px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jalurs as $j)
                            @php
                                $isOpen = $j->status === 'open';
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $j->nama_jalur }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $isOpen ? 'success' : 'secondary' }} badge-soft">
                                        {{ strtoupper($j->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="price">Rp {{ number_format($j->harga, 0, ',', '.') }}</span>
                                </td>
                                <td class="text-end actions">
                                    <a class="btn btn-sm btn-outline-primary px-3"
                                        href="{{ route('admin.jalur.edit', $j->id) }}">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.jalur.destroy', $j->id) }}"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger px-3"
                                            onclick="return confirm('Hapus jalur ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <div class="fw-bold mb-1">Belum ada jalur</div>
                                    <div class="small mb-3">Klik tombol “Tambah Jalur” untuk membuat jalur baru.</div>
                                    <a href="{{ route('admin.jalur.create') }}" class="btn btn-gradient">
                                        + Tambah Jalur
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
