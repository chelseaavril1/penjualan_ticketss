@extends('layouts.app')
@section('title', 'Pendaki Hari Ini')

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

        .table td,
        .table th {
            vertical-align: middle;
        }

        .id-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 52px;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 800;
            background: rgba(13, 110, 253, .10);
            border: 1px solid rgba(13, 110, 253, .22);
            color: #0d6efd;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">📅 Pendaki Hari Ini</div>
                <div class="opacity-75">Monitoring pendaki yang sedang mendaki / sudah kembali.</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <span class="pill">🗓️ Tanggal:
                    <b>{{ \Illuminate\Support\Carbon::parse($tanggal)->format('d M Y') }}</b>
                </span>
                <span class="pill">👥 Total:
                    <b>{{ $totalPendaki }}</b>
                </span>
                <a href="{{ route('home') }}" class="btn btn-light rounded-pill fw-semibold px-3">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4">

            <div class="alert alert-info rounded-3 mb-3">
                <div class="fw-bold mb-1">Ringkasan Hari Ini</div>
                <div class="small">
                    Total pendaki (sedang mendaki / sudah kembali): <b>{{ $totalPendaki }}</b>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th style="width:90px;">ID</th>
                            <th style="width:220px;">Jalur</th>
                            <th>Ketua</th>
                            <th style="width:120px;">Jumlah</th>
                            <th style="width:170px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($list as $p)
                            @php
                                $isOn = $p->status_pendakian === 'sedang_mendaki';
                                $color = $isOn ? 'primary' : 'success';
                            @endphp
                            <tr>
                                <td class="text-center">
                                    <span class="id-pill">#{{ $p->id }}</span>
                                </td>
                                <td class="fw-semibold">{{ $p->jalur->nama_jalur }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $p->nama_ketua }}</div>
                                    <div class="text-muted small">
                                        Tgl: {{ $p->tanggal_pendakian->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="text-center fw-semibold">{{ $p->jumlah_anggota }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $color }} badge-soft">
                                        {{ strtoupper($p->status_pendakian) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <div class="fw-bold mb-1">Tidak ada data</div>
                                    <div class="small">Belum ada pendaki terverifikasi pada tanggal ini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
