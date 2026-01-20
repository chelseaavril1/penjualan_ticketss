@extends('layouts.app')
@section('title', 'Upload Bukti Pembayaran')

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

        .upload-box {
            border: 1px dashed rgba(13, 110, 253, .45);
            border-radius: 14px;
            padding: 18px;
            background: rgba(13, 110, 253, .04);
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

        .form-control {
            border-radius: 12px;
            padding: 12px 14px;
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">💳 Upload Bukti Pembayaran</div>
                <div class="opacity-75">Unggah bukti transfer agar dapat diverifikasi oleh admin.</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <span class="pill">🧾 Pemesanan <b>#{{ $pemesanan->id }}</b></span>
                <span class="pill">💰 Total <b>Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</b></span>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4">

            <div class="alert alert-info rounded-3">
                <div class="fw-bold mb-1">Instruksi</div>
                <div class="small">
                    Upload bukti pembayaran berupa <b>JPG / PNG / PDF</b> dengan ukuran maksimal <b>5MB</b>.
                    Pastikan nominal dan tanggal transfer terlihat jelas.
                </div>
            </div>

            <form method="POST" action="{{ route('pemesanan.bayar.submit', $pemesanan->id) }}"
                enctype="multipart/form-data" class="row g-3" id="uploadForm" novalidate>
                @csrf

                <div class="col-12">
                    <div class="upload-box">
                        <label class="form-label fw-semibold mb-2">Bukti Pembayaran (JPG/PNG/PDF)</label>
                        <input type="file" name="bukti" class="form-control" required
                            accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" id="buktiInput">
                        <div class="form-text">Maks 5MB. Disarankan JPG/PNG agar cepat.</div>

                        <div class="mt-2 small text-muted" id="fileInfo" style="display:none;">
                            File dipilih: <b id="fileName">-</b>
                        </div>

                        <div class="invalid-feedback">Bukti pembayaran wajib diupload.</div>
                    </div>
                </div>

                <div class="col-12 d-flex justify-content-between mt-2">
                    <a href="{{ route('pemesanan.show', $pemesanan->id) }}"
                        class="btn btn-outline-secondary rounded-pill px-3">
                        ← Kembali
                    </a>
                    <button class="btn btn-gradient">
                        Kirim Bukti →
                    </button>
                </div>
            </form>

        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const form = document.getElementById('uploadForm');
                const input = document.getElementById('buktiInput');
                const info = document.getElementById('fileInfo');
                const fileName = document.getElementById('fileName');

                input.addEventListener('change', () => {
                    const f = input.files && input.files[0] ? input.files[0] : null;
                    if (f) {
                        info.style.display = '';
                        fileName.textContent = f.name;
                    } else {
                        info.style.display = 'none';
                        fileName.textContent = '-';
                    }
                });

                form.addEventListener('submit', (e) => {
                    if (!form.checkValidity()) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                    form.classList.add('was-validated');
                });
            });
        </script>
    @endpush
@endsection
