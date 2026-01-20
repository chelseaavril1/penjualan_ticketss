@extends('layouts.app')
@section('title', 'Booking - Data Pendaki')

@section('content')
    <style>
        .hero-mini {
            background: linear-gradient(135deg, #0f1e64 0%, #4b67a2 100%);
            color: white;
            padding: 24px 20px;
            border-radius: 12px;
            margin-bottom: 16px;
            box-shadow: 0 10px 25px rgba(15, 30, 100, .18);
        }

        .card-soft {
            border: none;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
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

        .stepper {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .step {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, .08);
            background: #fff;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .06);
        }

        .step .dot {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            background: #6c757d;
        }

        .step.active .dot {
            background: #0d6efd;
        }

        .step.done .dot {
            background: #198754;
        }

        .step small {
            display: block;
            color: #6c757d;
            margin-top: -2px;
        }

        .pendaki-card {
            border: 1px solid rgba(0, 0, 0, .06);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .06);
        }

        .pendaki-card .head {
            padding: 14px 14px 10px 14px;
            border-bottom: 1px solid rgba(0, 0, 0, .06);
            background: linear-gradient(135deg, rgba(102, 126, 234, .10) 0%, rgba(118, 75, 162, .10) 100%);
            border-top-left-radius: 14px;
            border-top-right-radius: 14px;
        }

        .pendaki-card .body {
            padding: 14px;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 999px;
            padding: 12px 18px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(102, 126, 234, .35);
            transition: transform .2s ease, box-shadow .2s ease;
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

        .alert-soft {
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, .06);
            box-shadow: 0 8px 18px rgba(0, 0, 0, .05);
        }
    </style>

    {{-- HEADER --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold" style="font-size: 1.4rem;">🧍 Data Pendaki</div>
                <div class="opacity-75">Lengkapi identitas (Nama, NIK, Foto KTP) untuk ketua dan anggota.</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <span class="pill">🛣️ Jalur: <b>{{ $jalur->nama_jalur }}</b></span>
                <span class="pill">📅 Tanggal:
                    <b>{{ \Illuminate\Support\Carbon::parse($flow['tanggal_pendakian'])->format('d M Y') }}</b>
                </span>
                <span class="pill">👥 Jumlah: <b>{{ $jumlah }}</b></span>
            </div>
        </div>
    </div>

    {{-- STEPPER --}}
    <div class="stepper mb-3">
        <div class="step done">
            <span class="dot">1</span>
            <div>
                <div class="fw-bold">Form Booking</div>
                <small>Jalur, tanggal, metode bayar</small>
            </div>
        </div>
        <div class="step active">
            <span class="dot">2</span>
            <div>
                <div class="fw-bold">Data Pendaki</div>
                <small>Identitas + foto KTP</small>
            </div>
        </div>
        <div class="step">
            <span class="dot">3</span>
            <div>
                <div class="fw-bold">Selesai</div>
                <small>Kode booking & pembayaran</small>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- FORM --}}
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="mb-1 fw-bold">Isi Identitas Pendaki</h5>
                        <div class="text-muted small">
                            Pastikan NIK sesuai KTP. Foto KTP harus jelas terbaca.
                        </div>
                    </div>

                    <div class="alert alert-warning alert-soft small mb-3">
                        <div class="fw-bold mb-1">Catatan penting</div>
                        <ul class="mb-0 ps-3">
                            <li>Upload foto KTP format <b>JPG/PNG/PDF</b> (disarankan JPG/PNG).</li>
                            <li>Ukuran file disarankan maksimal <b>2MB</b> per orang.</li>
                            <li>NIK boleh digunakan kembali untuk pendakian berikutnya (riwayat pendaki).</li>
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('booking.store') }}" enctype="multipart/form-data"
                        id="pendakiForm" novalidate>
                        @csrf

                        <div id="pendakiContainer"></div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('booking.form') }}" class="btn btn-outline-secondary rounded-pill px-3">
                                ← Kembali
                            </a>
                            <button class="btn btn-gradient text-white">
                                Simpan Booking →
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- SIDE SUMMARY --}}
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="fw-bold mb-2">Ringkasan</div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Jalur</span>
                        <span class="fw-semibold">{{ $jalur->nama_jalur }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Tanggal</span>
                        <span
                            class="fw-semibold">{{ \Illuminate\Support\Carbon::parse($flow['tanggal_pendakian'])->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Jumlah Pendaki</span>
                        <span class="fw-semibold">{{ $jumlah }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Ketua</span>
                        <span class="fw-semibold">Pendaki #1</span>
                    </div>

                    <div class="mt-3 text-muted small">
                        Setelah booking tersimpan, kamu bisa lanjut upload bukti pembayaran (jika pilih transfer) atau
                        langsung menggunakan kode booking (jika bayar offline).
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const jumlah = {{ (int) $jumlah }};
                const container = document.getElementById('pendakiContainer');
                const form = document.getElementById('pendakiForm');

                function buildCard(i) {
                    const role = i === 0 ? 'Ketua' : `Anggota ${i}`;
                    const badge = i === 0 ? `<span class="badge rounded-pill text-bg-primary">Wajib</span>` : '';

                    const card = document.createElement('div');
                    card.className = 'pendaki-card mb-3';

                    card.innerHTML = `
                        <div class="head d-flex justify-content-between align-items-center">
                            <div class="fw-bold">👤 ${role}</div>
                            ${badge}
                        </div>

                        <div class="body">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="pendaki[${i}][nama]" class="form-control" required
                                           placeholder="Contoh: Budi Santoso">
                                    <div class="invalid-feedback">Nama wajib diisi.</div>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">NIK</label>
                                    <input type="text" name="pendaki[${i}][nik]" class="form-control" required
                                           inputmode="numeric" placeholder="16 digit NIK">
                                    <div class="invalid-feedback">NIK wajib diisi.</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Foto KTP (JPG/PNG/PDF)</label>
                                    <input type="file" name="pendaki[${i}][ktp]" class="form-control" required
                                           accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
                                    <div class="form-text">Pastikan tulisan jelas dan tidak blur.</div>
                                    <div class="invalid-feedback">Foto KTP wajib diupload.</div>
                                </div>
                            </div>
                        </div>
                    `;

                    return card;
                }

                for (let i = 0; i < jumlah; i++) {
                    container.appendChild(buildCard(i));
                }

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
