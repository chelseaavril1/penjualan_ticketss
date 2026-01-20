@extends('layouts.app')
@section('title', 'Admin - Detail Pemesanan')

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

        .id-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 64px;
            padding: 7px 12px;
            border-radius: 999px;
            font-weight: 900;
            background: rgba(13, 110, 253, .12);
            border: 1px solid rgba(13, 110, 253, .25);
            color: #0d6efd;
        }

        .btn-pill {
            border-radius: 999px;
            padding: 10px 14px;
            font-weight: 800;
        }

        .table thead th {
            background: #f8f9fa;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .kvs .k {
            color: #6c757d;
            width: 120px;
            display: inline-block;
        }

        .leader-box {
            background: linear-gradient(135deg, rgba(13, 110, 253, .10), rgba(102, 16, 242, .08));
            border: 1px solid rgba(13, 110, 253, .20);
            border-radius: 14px;
            padding: 16px;
        }

        .leader-avatar {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: rgba(13, 110, 253, .15);
            border: 1px solid rgba(13, 110, 253, .25);
            color: #0d6efd;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">🧾 Detail Pemesanan</div>
                <div class="opacity-75">Periksa bukti bayar, status verifikasi, dan daftar pendaki.</div>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="pill">ID: <b>#{{ $pemesanan->id }}</b></span>
                @if ($pemesanan->kode_booking)
                    <span class="pill">Kode: <b>{{ $pemesanan->kode_booking }}</b></span>
                @endif
                <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-light rounded-pill fw-semibold px-3">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

    @php
        $veri = $pemesanan->status_verifikasi;
        $veriColor = $veri === 'approved' ? 'success' : ($veri === 'rejected' ? 'danger' : 'warning');

        $pay = $pemesanan->status_pembayaran;
        $payColor = $pay === 'paid' ? 'success' : ($pay === 'submitted' ? 'primary' : 'secondary');

        $pd = $pemesanan->status_pendakian;
        $pdColor = $pd === 'sedang_mendaki' ? 'primary' : ($pd === 'sudah_kembali' ? 'success' : 'secondary');

        $met = $pemesanan->metode_pembayaran === 'online_tf' ? 'Transfer (Online)' : 'Offline (Basecamp)';

        // cari ketua dari pivot peran
        $ketua = $pemesanan->pendakis->firstWhere('pivot.peran', 'ketua');
        // anggota = selain ketua
        $anggota = $pemesanan->pendakis->filter(fn($d) => $d->pivot->peran !== 'ketua')->values();
    @endphp

    <div class="row g-3">
        {{-- LEFT: DETAIL --}}
        <div class="col-lg-5">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="fw-bold">Ringkasan</div>
                        <span class="id-pill">#{{ $pemesanan->id }}</span>
                    </div>

                    <div class="kvs">
                        <div class="mb-2"><span class="k">User</span> <b>{{ $pemesanan->user->name }}</b></div>
                        <div class="mb-2"><span class="k">Jalur</span> <b>{{ $pemesanan->jalur->nama_jalur }}</b>
                        </div>
                        <div class="mb-2"><span class="k">Tanggal</span>
                            <b>{{ $pemesanan->tanggal_pendakian->format('d M Y') }}</b></div>
                        <div class="mb-2"><span class="k">Ketua</span> <b>{{ $pemesanan->nama_ketua }}</b></div>
                        <div class="mb-2"><span class="k">Jumlah</span> <b>{{ $pemesanan->jumlah_anggota }}</b></div>
                        <div class="mb-2">
                            <span class="k">Total</span>
                            <b>Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</b>
                        </div>

                        <div class="mb-2"><span class="k">Metode</span> <b>{{ $met }}</b></div>

                        <div class="mb-2">
                            <span class="k">Pembayaran</span>
                            <span class="badge text-bg-{{ $payColor }} badge-soft">{{ strtoupper($pay) }}</span>
                        </div>

                        <div class="mb-2">
                            <span class="k">Verifikasi</span>
                            <span class="badge text-bg-{{ $veriColor }} badge-soft">{{ strtoupper($veri) }}</span>
                        </div>

                        <div class="mb-2">
                            <span class="k">Pendakian</span>
                            <span class="badge text-bg-{{ $pdColor }} badge-soft">{{ strtoupper($pd) }}</span>
                        </div>
                    </div>

                    {{-- Bukti bayar --}}
                    @if ($pemesanan->bukti_bayar_path)
                        <div class="alert alert-info rounded-3 mt-3 mb-0">
                            <div class="fw-bold mb-1">Bukti Transfer</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <a class="btn btn-outline-primary btn-pill btn-sm" target="_blank"
                                    href="{{ asset('storage/' . $pemesanan->bukti_bayar_path) }}">
                                    Lihat Bukti
                                </a>
                                <span class="text-muted small align-self-center">
                                    Upload: {{ optional($pemesanan->bukti_bayar_uploaded_at)->format('d M Y H:i') ?? '-' }}
                                </span>
                            </div>
                        </div>
                    @endif

                    {{-- Kode booking --}}
                    @if ($pemesanan->kode_booking)
                        <div class="alert alert-success rounded-3 mt-3">
                            <div class="fw-bold">Kode Booking</div>
                            <div class="fs-4 fw-bold">{{ $pemesanan->kode_booking }}</div>
                            <div class="small text-muted">Kode ini dipakai saat check-in / redeem di basecamp.</div>
                        </div>
                    @endif

                    {{-- Reject reason --}}
                    @if ($pemesanan->status_verifikasi === 'rejected' && $pemesanan->reject_reason)
                        <div class="alert alert-danger rounded-3 mt-3 mb-0">
                            <div class="fw-bold">Alasan Ditolak</div>
                            <div class="small">{{ $pemesanan->reject_reason }}</div>
                        </div>
                    @endif

                    {{-- ACTIONS: approve/reject --}}
                    @if (
                        $pemesanan->metode_pembayaran === 'online_tf' &&
                            $pemesanan->status_pembayaran === 'submitted' &&
                            $pemesanan->status_verifikasi === 'pending')
                        <div class="mt-4 d-flex gap-2 flex-wrap">
                            <form method="POST" action="{{ route('admin.pemesanan.approve', $pemesanan->id) }}">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-success btn-pill"
                                    onclick="return confirm('Approve pemesanan ini? Kode booking akan dibuat.');">
                                    ✓ Approve
                                </button>
                            </form>

                            <button class="btn btn-danger btn-pill" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                ✕ Reject
                            </button>
                        </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: KETUA + ANGGOTA --}}
        <div class="col-lg-7">
            {{-- KETUA CARD --}}
            <div class="card card-soft mb-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="fw-bold">Ketua Pendaki</div>
                            <div class="text-muted small">Ditampilkan terpisah untuk memudahkan pengecekan.</div>
                        </div>
                        <span class="badge text-bg-primary badge-soft">KETUA</span>
                    </div>

                    @if ($ketua)
                        <div class="leader-box">
                            <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between">
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="leader-avatar">👤</div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 1.05rem;">{{ $ketua->nama }}</div>
                                        <div class="text-muted small">NIK: <b>{{ $ketua->nik }}</b></div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2 flex-wrap">
                                    <a class="btn btn-sm btn-outline-primary rounded-pill px-3" target="_blank"
                                        href="{{ asset('storage/' . $ketua->pivot->ktp_path) }}">
                                        Lihat KTP
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning rounded-3 mb-0">
                            Data ketua tidak ditemukan di pivot. Pastikan pivot peran ketua tersimpan benar.
                        </div>
                    @endif
                </div>
            </div>

            {{-- ANGGOTA TABLE --}}
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="fw-bold">Daftar Anggota</div>
                            <div class="text-muted small">Selain ketua. Data NIK & KTP digunakan untuk pendataan basecamp.
                            </div>
                        </div>
                        <span class="badge rounded-pill text-bg-light border">
                            Total: <b>{{ $anggota->count() }}</b>
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width:70px;">No</th>
                                    <th>Nama</th>
                                    <th style="width:180px;">NIK</th>
                                    <th style="width:120px;">KTP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($anggota as $i => $d)
                                    <tr>
                                        <td class="text-center fw-semibold">{{ $i + 1 }}</td>
                                        <td class="fw-semibold">{{ $d->nama }}</td>
                                        <td>{{ $d->nik }}</td>
                                        <td>
                                            <a class="btn btn-sm btn-outline-primary rounded-pill px-3" target="_blank"
                                                href="{{ asset('storage/' . $d->pivot->ktp_path) }}">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            Tidak ada anggota (selain ketua).
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- MODAL REJECT --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px;">
                <form method="POST" action="{{ route('admin.pemesanan.reject', $pemesanan->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Reject Pemesanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-warning rounded-3">
                            <div class="fw-bold mb-1">Catatan</div>
                            <div class="small">Berikan alasan yang jelas agar user bisa memperbaiki dan mengulang upload.
                            </div>
                        </div>

                        <label class="form-label fw-semibold">Alasan</label>
                        <textarea name="reject_reason" class="form-control" rows="4" required
                            placeholder="Contoh: Bukti transfer tidak jelas / nominal tidak sesuai / rekening salah."></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-3"
                            data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button class="btn btn-danger btn-pill">
                            ✕ Reject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
