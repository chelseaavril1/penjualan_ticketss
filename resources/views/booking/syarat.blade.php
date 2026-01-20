@extends('layouts.app')

@section('title', 'Syarat & Ketentuan')

@section('content')
    <style>
        .hero-syarat {
            background: linear-gradient(135deg, #0f1e64 0%, #4b67a2 100%);
            color: white;
            padding: 60px 20px;
            margin-bottom: 40px;
            border-radius: 10px;
        }

        .card-syarat {
            border: none;
            border-radius: 12px;
            margin-bottom: 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .card-syarat:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }

        .icon-large {
            font-size: 40px;
            margin-right: 15px;
        }

        .biaya-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            align-items: center;
        }

        .biaya-item:last-child {
            border-bottom: none;
        }

        .biaya-item .harga {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }

        .syarat-list {
            list-style: none;
            padding: 0;
        }

        .syarat-list li {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: flex-start;
        }

        .syarat-list li:before {
            content: "✓";
            color: #28a745;
            font-weight: bold;
            font-size: 18px;
            margin-right: 12px;
            min-width: 20px;
        }

        .syarat-list li:last-child {
            border-bottom: none;
        }

        .larangan-list {
            list-style: none;
            padding: 0;
        }

        .larangan-list li {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: flex-start;
        }

        .larangan-list li:before {
            content: "✕";
            color: #dc3545;
            font-weight: bold;
            font-size: 18px;
            margin-right: 12px;
            min-width: 20px;
        }

        .larangan-list li:last-child {
            border-bottom: none;
        }

        .btn-setuju {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px 50px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-setuju:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.6);
            color: white;
        }

        .highlight-warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>

    <div class="container my-5">

        <!-- HERO SECTION -->
        <div class="text-center hero-syarat">
            <h1 class="mb-3 fw-bold" style="font-size: 2.5rem;">⛰️ Syarat & Ketentuan Pendakian</h1>
            <p style="font-size: 1.1rem;">Harap baca dengan seksama sebelum melanjutkan pemesanan tiket</p>
        </div>

        <!-- BIAYA PENDAKIAN -->
        <div class="shadow-lg card card-syarat">
            <div class="card-header-custom">
                <h4 class="mb-0"><span class="icon-large">💰</span>Biaya Pendakian</h4>
            </div>
            <div class="p-4 card-body">
                <div class="biaya-item">
                    <span>Tiket masuk per orang</span>
                    <span class="harga">Rp 20.000</span>
                </div>
                <div class="biaya-item">
                    <span>Asuransi per orang</span>
                    <span class="harga">Rp 2.000</span>
                </div>
                <div class="biaya-item">
                    <span>Parkir motor (per malam)</span>
                    <span class="harga">Rp 3.000</span>
                </div>
                <div class="biaya-item">
                    <span>Parkir mobil (per malam)</span>
                    <span class="harga">Rp 5.000</span>
                </div>
                <div class="mt-3 highlight-warning">
                    <small><strong>💡 Tips:</strong> Harga tersebut adalah biaya per orang, hitung total sesuai jumlah
                        pendaki Anda.</small>
                </div>
            </div>
        </div>

        <!-- SYARAT PENDAKIAN -->
        <div class="shadow-lg card card-syarat">
            <div class="card-header-custom">
                <h4 class="mb-0"><span class="icon-large">📋</span>Syarat Pendakian</h4>
            </div>
            <div class="p-4 card-body">
                <ul class="syarat-list">
                    <li>Sehat jasmani dan rohani (pastikan tubuh Anda dalam kondisi baik)</li>
                    <li>Membawa identitas diri asli (KTP, Kartu Pelajar, atau Paspor)</li>
                    <li>Mengisi data pendaki dengan benar dan akurat</li>
                    <li>Wajib membawa kantong sampah untuk menjaga kebersihan alam</li>
                    <li>Pendaki <strong>WAJIB NAIK dan TURUN</strong> di pos yang sama</li>
                    <li>Melaporkan diri ke petugas pos pada setiap pergantian pos</li>
                </ul>
            </div>
        </div>

        <!-- LARANGAN -->
        <div class="shadow-lg card card-syarat" style="border-left: 4px solid #dc3545;">
            <div class="card-header-custom" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                <h4 class="mb-0"><span class="icon-large">🚫</span>Larangan Ketat</h4>
            </div>
            <div class="p-4 card-body">
                <ul class="larangan-list">
                    <li>Dilarang membuang sampah sembarangan (bawa sampah kembali)</li>
                    <li>Dilarang membawa dan mengonsumsi minuman keras & narkoba</li>
                    <li>Dilarang merusak atau mencoret tanda penanda jalur pendakian</li>
                    <li>Dilarang mendaki di luar jalur resmi yang telah ditentukan</li>
                    <li>Wanita yang sedang menstruasi dan hamil <strong>disarankan tidak mendaki</strong></li>
                    <li>Dilarang menggunakan peralatan yang tidak standar dan berbahaya</li>
                </ul>
            </div>
        </div>

        <!-- INFORMASI TAMBAHAN -->
        <div class="shadow-lg card card-syarat">
            <div class="card-header-custom" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                <h4 class="mb-0"><span class="icon-large">ℹ️</span>Informasi Penting</h4>
            </div>
            <div class="p-4 card-body">
                <ul class="syarat-list">
                    <li><strong>Waktu Operasional:</strong> 04:00 - 18:00 (weekend 24jam)</li>
                    <li><strong>Durasi Pendakian:</strong> 6-8 jam naik, 4-5 jam turun</li>
                    <li><strong>Jaminan Keselamatan:</strong> Tim penyelamat tersedia 24 jam</li>
                    <li><strong>Cuaca:</strong> Pendakian dibatalkan jika ada kondisi cuaca ekstrem</li>
                </ul>
            </div>
        </div>

        <!-- TOMBOL SETUJU -->
        <div class="mt-5 text-center">
            <a href="{{ route('booking.form') }}" class="text-white btn btn-setuju">
                ✓ Saya Setuju & Lanjutkan Pemesanan
            </a>
        </div>

    </div>
@endsection
