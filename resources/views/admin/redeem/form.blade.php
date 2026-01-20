@extends('layouts.app')
@section('title', 'Redeem Kode')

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

        .btn-pill {
            border-radius: 999px;
            padding: 10px 14px;
            font-weight: 800;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 14px;
            font-weight: 700;
            letter-spacing: .02em;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">✅ Redeem Kode Booking</div>
                <div class="opacity-75">Input kode saat check-in di basecamp untuk mengubah status pendakian.</div>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="pill">Admin Panel</span>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-pill fw-semibold px-3">
                    ← Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4">
            <div class="mb-3">
                <div class="fw-bold">Form Redeem</div>
                <div class="text-muted small">Kode booking biasanya didapat setelah verifikasi (atau offline).</div>
            </div>

            <form method="POST" action="{{ route('admin.redeem.submit') }}" class="row g-3" novalidate>
                @csrf

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kode Booking</label>
                    <input name="kode_booking" class="form-control" required placeholder="BK-XXXXXXXX"
                        value="{{ old('kode_booking') }}">
                    <div class="form-text">Contoh: BK-8F2A19C1</div>
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    <div class="w-100 p-3 rounded-3 border bg-light">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="mark_paid" value="1" id="markPaid"
                                @checked(old('mark_paid'))>
                            <label class="form-check-label fw-semibold" for="markPaid">
                                Jika OFFLINE, tandai sudah bayar
                            </label>
                        </div>
                        <div class="text-muted small mt-1">
                            Jika pembayaran dilakukan di basecamp, centang ini agar status pembayaran ikut diperbarui.
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex justify-content-between mt-2">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                        ← Dashboard
                    </a>
                    <button class="btn btn-success btn-pill" onclick="return confirm('Redeem kode ini untuk check-in?');">
                        ✓ Redeem / Check-in
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
