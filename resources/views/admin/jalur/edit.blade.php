@extends('layouts.app')
@section('title', 'Edit Jalur')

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

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px 14px;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">✏️ Edit Jalur</div>
                <div class="opacity-75">Perbarui informasi jalur (status & harga) untuk booking pendakian.</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <span class="pill">🛣️ Jalur: <b>{{ $jalur->nama_jalur }}</b></span>
                <a href="{{ route('admin.jalur.index') }}" class="btn btn-light rounded-pill fw-semibold px-3">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4">
            <div class="mb-3">
                <h5 class="mb-1 fw-bold">Form Edit</h5>
                <div class="text-muted small">Jalur CLOSED tidak bisa dipilih saat booking.</div>
            </div>

            <form method="POST" action="{{ route('admin.jalur.update', $jalur->id) }}" class="row g-3" novalidate>
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Jalur</label>
                    <input name="nama_jalur" class="form-control" required value="{{ $jalur->nama_jalur }}"
                        placeholder="Contoh: Jalur Panderman">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="open" @selected($jalur->status === 'open')>OPEN</option>
                        <option value="closed" @selected($jalur->status === 'closed')>CLOSED</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Harga / Orang</label>
                    <input type="number" name="harga" class="form-control" min="0" required
                        value="{{ $jalur->harga }}" placeholder="10000">
                    <div class="form-text">Contoh: 10000 (tanpa titik/koma).</div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsi singkat jalur...">{{ $jalur->deskripsi }}</textarea>
                </div>

                <div class="col-12 d-flex justify-content-between mt-2">
                    <a href="{{ route('admin.jalur.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                        ← Kembali
                    </a>
                    <button class="btn btn-gradient">
                        Update →
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
