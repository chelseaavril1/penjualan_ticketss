@extends('layouts.app')
@section('title', 'Monitoring Pendaki')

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

        .btn-pill {
            border-radius: 999px;
            padding: 8px 14px;
            font-weight: 800;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">🧭 Monitoring Pendaki</div>
                <div class="opacity-75">Daftar kelompok yang statusnya <b>SEDANG MENDAKI</b>.</div>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="pill">Status: <b>SEDANG MENDAKI</b></span>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-pill fw-semibold px-3">
                    ← Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="fw-bold">Monitoring (Sedang Mendaki)</div>
                    <div class="text-muted small">Klik “Tandai Kembali” saat kelompok sudah turun / checkout.</div>
                </div>
                <div class="text-muted small">
                    Total: <b>{{ $items->count() }}</b> kelompok
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:90px;">ID</th>
                            <th style="width:220px;">Jalur</th>
                            <th style="width:140px;">Tgl</th>
                            <th>Ketua</th>
                            <th style="width:200px;">Check-in</th>
                            <th style="width:190px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $p)
                            <tr>
                                <td class="text-center">
                                    <span class="id-pill">#{{ $p->id }}</span>
                                </td>
                                <td class="fw-semibold">{{ $p->jalur->nama_jalur }}</td>
                                <td class="fw-semibold">{{ $p->tanggal_pendakian->format('d M Y') }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $p->nama_ketua }}</div>
                                    <div class="text-muted small">Pendaki: <b>{{ $p->jumlah_anggota }}</b></div>
                                </td>
                                <td>
                                    <span class="badge text-bg-primary badge-soft">
                                        {{ optional($p->checkin_at)->format('d M Y H:i') ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.monitoring.kembali', $p->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-success btn-pill btn-sm"
                                            onclick="return confirm('Tandai kelompok ini sudah kembali?')">
                                            ✓ Tandai Kembali
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <div class="fw-bold mb-1">Tidak ada yang sedang mendaki</div>
                                    <div class="small">Semua kelompok sudah kembali atau belum check-in.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
