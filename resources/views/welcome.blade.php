@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
    <style>
        .hero-wrap {
            border-radius: 1.5rem;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, .08);
            box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .06);
            background: #fff
        }

        .hero-bg {
            height: 520px;
            background-size: cover;
            background-position: center;
            position: relative
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .40)
        }

        .hero-fade {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 112px;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0), #fff)
        }

        .hero-content {
            position: relative;
            height: 100%;
            padding: 0 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff
        }

        .info-card {
            border-radius: 1.25rem;
            border: 1px solid rgba(0, 0, 0, .08);
            box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .06);
            background: #fff;
            height: 100%
        }

        .flow-wrap {
            border-radius: 1.5rem;
            border: 1px solid rgba(0, 0, 0, .08);
            box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .06);
            background: #fff
        }

        .flow-card {
            border-radius: 1.25rem;
            border: 1px solid rgba(0, 0, 0, .08);
            background: #f8f9fa;
            height: 100%
        }

        .step-badge {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            background: #0d6efd
        }
    </style>
@endpush

@section('content')
    <div class="container py-2">

        <section class="hero-wrap">
            <div class="hero-bg" style="background-image:url('{{ asset('images/sabana.jpg') }}')">
                <div class="hero-overlay"></div>
                <div class="hero-fade"></div>
                <div class="hero-content">
                    <h1 class="mb-3" style="font-weight:800; letter-spacing:-0.02em;">
                        <span class="d-block" style="font-size: clamp(2rem, 4vw, 3.25rem); line-height:1.1;">
                            Selamat Datang,<br>Booking Online Pendakian<br>Gunung Buthak
                        </span>
                    </h1>

                    <p class="mb-0"
                        style="max-width:720px; font-size: clamp(1rem, 1.4vw, 1.125rem); color: rgba(255,255,255,.9);">
                        Gunung yang memiliki sabana yang luas dan indah<br>Dengan ketinggian 2.868 mdpl
                    </p>

                    <div class="mt-4">
                        <a href="{{ route('booking.syarat') }}"
                            class="btn btn-primary btn-lg rounded-pill px-5 shadow">Booking</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-4 mt-md-5">
            <div class="row g-3 g-md-4">
                <div class="col-12 col-md-4">
                    <div class="info-card p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Jalur Tersedia</h5>
                        <p class="text-muted small mb-0">Lihat jalur pendakian Gunung Buthak yang saat ini terbuka.</p>
                        <a href="{{ route('jalur.index') }}"
                            class="mt-auto pt-3 text-primary fw-semibold text-decoration-none">Lihat Detail →</a>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="info-card p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Pendaki Hari Ini</h5>
                        <p class="text-muted small mb-0">Cek jumlah pendaki hari ini (yang sudah check-in / selesai).</p>
                        <a href="{{ route('hari_ini.index') }}"
                            class="mt-auto pt-3 text-primary fw-semibold text-decoration-none">Lihat →</a>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="info-card p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Pemesanan Saya</h5>
                        <p class="text-muted small mb-0">Kelola dan lihat detail pemesanan yang telah Anda buat.</p>
                        <a href="{{ route('pemesanan.index') }}"
                            class="mt-auto pt-3 text-primary fw-semibold text-decoration-none">Kelola Pemesanan →</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="flow-wrap p-4 p-md-5 mt-4 mt-md-5">
            <div class="text-center mb-4 mb-md-5">
                <h2 class="mb-2" style="font-weight:800;">Alur Booking Pendakian</h2>
                <p class="text-muted mb-0" style="max-width:860px; margin:0 auto;">
                    Booking dapat dilakukan 24/7. Proses verifikasi dilakukan hari Senin–Jumat pukul 08.00–15.00.
                </p>
            </div>

            <div class="row g-3 g-md-4">
                <div class="col-12 col-md-4">
                    <div class="flow-card p-4">
                        <div class="step-badge">1</div>
                        <h5 class="mt-3 fw-bold">Mulai Booking</h5>
                        <p class="text-muted small mb-0">
                            Klik tombol <b>Booking</b>, lalu pilih <b>jalur</b>, <b>tanggal pendakian</b>, <b>jumlah
                                pendaki</b>,
                            dan <b>metode pembayaran</b>.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="flow-card p-4">
                        <div class="step-badge">2</div>
                        <h5 class="mt-3 fw-bold">Isi Data Ketua & Anggota</h5>
                        <p class="text-muted small mb-0">
                            Lengkapi <b>Nama</b>, <b>NIK</b>, dan upload <b>foto KTP</b> untuk ketua serta seluruh anggota
                            (untuk mempercepat pendataan di basecamp).
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="flow-card p-4">
                        <div class="step-badge">3</div>
                        <h5 class="mt-3 fw-bold">Kirim Booking</h5>
                        <p class="text-muted small mb-0">
                            Setelah data lengkap, submit booking. Sistem akan membuat data kelompok untuk diproses petugas.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="flow-card p-4">
                        <div class="step-badge">4</div>
                        <h5 class="mt-3 fw-bold">Pembayaran (Transfer / Offline)</h5>
                        <p class="text-muted small mb-0">
                            Jika pilih <b>Transfer</b>, lakukan transfer lalu <b>upload bukti</b>.
                            Jika pilih <b>Bayar di Basecamp</b>, pembayaran dilakukan saat check-in.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="flow-card p-4">
                        <div class="step-badge">5</div>
                        <h5 class="mt-3 fw-bold">Verifikasi & Kode Booking</h5>
                        <p class="text-muted small mb-0">
                            Admin memverifikasi data & pembayaran. Setelah disetujui, Anda akan mendapat <b>kode booking</b>
                            untuk check-in.
                        </p>
                    </div>
                </div>

                <div class="col-12">
                    <div class="flow-card p-4">
                        <div class="step-badge">6</div>
                        <h5 class="mt-3 fw-bold">Redeem di Basecamp & Monitoring</h5>
                        <p class="text-muted small mb-0">
                            Tunjukkan <b>kode booking</b> saat check-in. Petugas melakukan <b>redeem</b> sehingga status
                            menjadi
                            <b>sedang mendaki</b>, lalu dimonitor sampai <b>sudah kembali</b>.
                        </p>
                    </div>
                </div>
            </div>

        </section>

    </div>
@endsection
