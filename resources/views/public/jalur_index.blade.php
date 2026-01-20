@extends('layouts.app')
@section('title', 'Jalur Pendakian')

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

        .badge-soft {
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 800;
            letter-spacing: .02em;
        }

        .table thead th {
            background: #f8f9fa;
        }

        .table td, .table th {
            vertical-align: middle;
        }

        .desc {
            max-width: 520px;
            white-space: normal;
        }

        .price {
            font-weight: 800;
            color: #0d6efd;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">🛣️ Jalur Pendakian Gunung Buthak</div>
                <div class="opacity-75">Daftar jalur yang tersedia beserta status dan biaya per pendaki.</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <span class="pill">⛰️ Gunung: <b>Buthak</b></span>
                <a href="{{ route('booking.syarat') }}" class="btn btn-light rounded-pill fw-semibold px-3">
                    Booking
                </a>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4">

            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="fw-bold">Daftar Jalur</div>
                    <div class="text-muted small">Pilih jalur saat booking. Jalur yang dipilih tidak dapat diubah.</div>
                </div>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-3">
                    ← Kembali
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th style="width:220px;">Nama Jalur</th>
                            <th style="width:140px;">Status</th>
                            <th style="width:190px;">Harga</th>
                            <th>Deskripsi</th>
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
                                    <span class="price">
                                        Rp {{ number_format($j->harga, 0, ',', '.') }}
                                    </span>
                                    <span class="text-muted">/org</span>
                                </td>
                                <td class="text-muted desc">
                                    {{ $j->deskripsi ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <div class="fw-bold mb-1">Belum ada jalur</div>
                                    <div class="small">Silakan hubungi admin untuk menambahkan jalur.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
