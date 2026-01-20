@extends('layouts.app')
@section('title', 'Pemesanan Saya')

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

        .row-meta {
            color: #6c757d;
            font-size: 13px;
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
                <div class="fw-bold" style="font-size: 1.4rem;">📌 Pemesanan Saya</div>
                <div class="opacity-75">Lihat status verifikasi, pembayaran, dan pendakian untuk setiap booking.</div>
            </div>

            <a href="{{ route('booking.syarat') }}" class="btn btn-gradient">
                + Booking
            </a>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="fw-bold">Riwayat Pemesanan</div>
                    <div class="row-meta">Klik detail untuk lihat daftar pendaki, kode booking, dan upload bukti bayar.
                    </div>
                </div>
                <div class="text-muted small">
                    Total tampil: <b>{{ $items->count() }}</b>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th style="width:90px;">ID</th>
                            <th>Jalur</th>
                            <th style="width:140px;">Tanggal</th>
                            <th style="width:120px;">Metode</th>
                            <th style="width:150px;">Verifikasi</th>
                            <th style="width:150px;">Pendakian</th>
                            <th style="width:120px;"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($items as $p)
                            @php
                                $veri = $p->status_verifikasi;
                                $veriColor =
                                    $veri === 'approved' ? 'success' : ($veri === 'rejected' ? 'danger' : 'warning');

                                $pd = $p->status_pendakian;
                                $pdColor =
                                    $pd === 'sedang_mendaki'
                                        ? 'primary'
                                        : ($pd === 'sudah_kembali'
                                            ? 'success'
                                            : 'secondary');

                                $met = $p->metode_pembayaran === 'online_tf' ? 'Transfer' : 'Offline';
                            @endphp

                            <tr>
                                <td class="text-center">
                                    <span class="id-pill">#{{ $p->id }}</span>
                                </td>

                                <td>
                                    <div class="fw-semibold">{{ $p->jalur->nama_jalur }}</div>
                                    <div class="text-muted small">
                                        Total: <b>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</b> •
                                        Pendaki: <b>{{ $p->jumlah_anggota }}</b>
                                    </div>
                                </td>

                                <td class="fw-semibold">{{ $p->tanggal_pendakian->format('d M Y') }}</td>

                                <td>
                                    <span class="badge rounded-pill text-bg-light border">
                                        {{ $met }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge text-bg-{{ $veriColor }} badge-soft">
                                        {{ strtoupper($veri) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge text-bg-{{ $pdColor }} badge-soft">
                                        {{ strtoupper($pd) }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                        href="{{ route('pemesanan.show', $p->id) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <div class="fw-bold mb-1">Belum ada pemesanan</div>
                                    <div class="small mb-3">Klik tombol Booking untuk mulai pemesanan pendakian.</div>
                                    <a href="{{ route('booking.syarat') }}" class="btn btn-gradient">
                                        + Booking Sekarang
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>
@endsection
