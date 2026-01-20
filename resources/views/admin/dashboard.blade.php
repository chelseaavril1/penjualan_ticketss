@extends('layouts.app')
@section('title', 'Admin Dashboard')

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

        .stat-card .label {
            color: #6c757d;
            font-size: .9rem;
            font-weight: 700;
        }

        .stat-card .value {
            font-size: 1.8rem;
            font-weight: 900;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 900;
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
                <div class="fw-bold" style="font-size: 1.4rem;">📊 Admin Dashboard</div>
                <div class="opacity-75">Ringkasan data & akses cepat fitur admin.</div>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="pill">Gunung Buthak</span>
                <span class="pill">Role: <b>Admin</b></span>
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card card-soft stat-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">Jalur</div>
                        <div class="value">{{ $jalur }}</div>
                    </div>
                    <div class="stat-icon"
                        style="background: rgba(13,110,253,.12); border:1px solid rgba(13,110,253,.25); color:#0d6efd;">
                        🛣️
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-soft stat-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">User</div>
                        <div class="value">{{ $user }}</div>
                    </div>
                    <div class="stat-icon"
                        style="background: rgba(25,135,84,.12); border:1px solid rgba(25,135,84,.25); color:#198754;">
                        👤
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-soft stat-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">Pemesanan</div>
                        <div class="value">{{ $pemesanan }}</div>
                    </div>
                    <div class="stat-icon"
                        style="background: rgba(102,16,242,.10); border:1px solid rgba(102,16,242,.25); color:#6610f2;">
                        🧾
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-soft stat-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="label">Need Review</div>
                        <div class="value">{{ $need_review }}</div>
                    </div>
                    <div class="stat-icon"
                        style="background: rgba(255,193,7,.16); border:1px solid rgba(255,193,7,.35); color:#b58100;">
                        ⚠️
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- QUICK ACTIONS --}}
    <div class="card card-soft mt-3">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <div>
                    <div class="fw-bold">Aksi Cepat</div>
                    <div class="text-muted small">Langsung menuju menu yang sering dipakai.</div>
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap mt-2">
                <a href="{{ route('admin.jalur.index') }}" class="btn btn-primary btn-pill">
                    🛣️ Kelola Jalur
                </a>

                <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-outline-primary btn-pill">
                    🧾 Data Pemesanan
                </a>

                <a href="{{ route('admin.redeem.form') }}" class="btn btn-success btn-pill">
                    ✅ Redeem Kode
                </a>

                <a href="{{ route('admin.monitoring.index') }}" class="btn btn-warning btn-pill">
                    🧭 Monitoring
                </a>
            </div>
        </div>
    </div>
@endsection
