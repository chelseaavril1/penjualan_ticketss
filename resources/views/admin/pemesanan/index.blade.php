@extends('layouts.app')
@section('title', 'Admin - Pemesanan')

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

        .form-select,
        .form-control {
            border-radius: 12px;
            padding: 12px 14px;
        }

        .btn-pill {
            border-radius: 999px;
            padding: 10px 14px;
            font-weight: 800;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">📌 Data Pemesanan</div>
                <div class="opacity-75">Filter berdasarkan jalur, tanggal, verifikasi, pembayaran, dan status pendakian.
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="pill">Admin Panel</span>
                <a href="{{ route('admin.redeem.form') }}" class="btn btn-light rounded-pill fw-semibold px-3">
                    ✅ Redeem Kode
                </a>
            </div>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card card-soft mb-3">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="fw-bold">Filter</div>
                <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                    Reset
                </a>
            </div>

            <form class="row g-2">
                {{-- ROW 1: Jalur + Tanggal --}}
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Jalur</label>
                    <select name="jalur_id" class="form-select">
                        <option value="">- Semua Jalur -</option>
                        @foreach ($jalurs as $j)
                            <option value="{{ $j->id }}" @selected((string) request('jalur_id') === (string) $j->id)>
                                {{ $j->nama_jalur }} ({{ strtoupper($j->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Tanggal Dari</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Tanggal Sampai</label>
                    <input type="date" name="tanggal_sampai" class="form-control"
                        value="{{ request('tanggal_sampai') }}">
                </div>

                <div class="col-md-2 d-grid">
                    <label class="form-label small text-muted mb-1">&nbsp;</label>
                    <button class="btn btn-gradient btn-pill">
                        Filter
                    </button>
                </div>

                {{-- ROW 2: Status --}}
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Verifikasi</label>
                    <select name="verifikasi" class="form-select">
                        <option value="">- Semua -</option>
                        <option value="pending" @selected(request('verifikasi') === 'pending')>PENDING</option>
                        <option value="approved" @selected(request('verifikasi') === 'approved')>APPROVED</option>
                        <option value="rejected" @selected(request('verifikasi') === 'rejected')>REJECTED</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Pembayaran</label>
                    <select name="pembayaran" class="form-select">
                        <option value="">- Semua -</option>
                        <option value="unpaid" @selected(request('pembayaran') === 'unpaid')>UNPAID</option>
                        <option value="submitted" @selected(request('pembayaran') === 'submitted')>SUBMITTED</option>
                        <option value="paid" @selected(request('pembayaran') === 'paid')>PAID</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Pendakian</label>
                    <select name="pendakian" class="form-select">
                        <option value="">- Semua -</option>
                        <option value="belum_naik" @selected(request('pendakian') === 'belum_naik')>BELUM NAIK</option>
                        <option value="sedang_mendaki" @selected(request('pendakian') === 'sedang_mendaki')>SEDANG MENDAKI</option>
                        <option value="sudah_kembali" @selected(request('pendakian') === 'sudah_kembali')>SUDAH KEMBALI</option>
                    </select>
                </div>
            </form>

            <div class="mt-2 text-muted small">
                * Jika hanya ingin 1 tanggal tertentu, isi <b>Tanggal Dari</b> dan <b>Tanggal Sampai</b> dengan tanggal yang
                sama.
            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card card-soft">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="fw-bold">Daftar Pemesanan</div>
                    <div class="text-muted small">Klik detail untuk verifikasi / cek bukti bayar / lihat daftar pendaki.
                    </div>
                </div>
                <div class="text-muted small">
                    Tampil: <b>{{ $items->count() }}</b> (Total: <b>{{ $items->total() }}</b>)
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
                            <th style="width:120px;">Metode</th>
                            <th style="width:170px;">Verifikasi</th>
                            <th style="width:170px;">Pendakian</th>
                            <th style="width:120px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $p)
                            @php
                                $met = $p->metode_pembayaran === 'online_tf' ? 'TF' : 'Offline';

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
                            @endphp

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
                                    <span class="badge rounded-pill text-bg-light border">{{ $met }}</span>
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
                                        href="{{ route('admin.pemesanan.show', $p->id) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <div class="fw-bold mb-1">Tidak ada data</div>
                                    <div class="small">Coba ubah filter atau reset filter.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection