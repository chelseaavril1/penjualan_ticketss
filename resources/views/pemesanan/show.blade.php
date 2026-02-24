@extends('layouts.app')
@section('title', 'Detail Pemesanan')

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

        .chat-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .chat-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
        }

        .card-soft {
            border: none;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .kv {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, .06);
        }

        .kv:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .kv .k {
            color: #6c757d;
            font-size: 13px;
        }

        .kv .v {
            font-weight: 700;
            color: #111827;
            text-align: right;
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

        .code-box {
            border-radius: 16px;
            padding: 16px;
            background: linear-gradient(135deg, rgba(25, 135, 84, .16) 0%, rgba(25, 135, 84, .08) 100%);
            border: 1px solid rgba(25, 135, 84, .25);
        }

        .code-text {
            letter-spacing: .12em;
            font-weight: 900;
            font-size: 1.7rem;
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

        .table thead th {
            background: #f8f9fa;
        }

        .badge-soft {
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 800;
            letter-spacing: .02em;
        }
    </style>

    @php
        // Urutkan: Ketua dulu, baru anggota
        $ketua = $pemesanan->pendakis->firstWhere('pivot.peran', 'ketua');
        $anggota = $pemesanan->pendakis->filter(fn($x) => $x->pivot->peran !== 'ketua')->values();
    @endphp

    {{-- HEADER --}}
    <div class="hero-mini">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <div class="fw-bold" style="font-size: 1.4rem;">🧾 Detail Pemesanan</div>
                    <div class="opacity-75">Pantau status verifikasi, pembayaran, dan pendakian.</div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('chat.index') }}" class="btn btn-success btn-sm px-3" title="Chat dengan Admin">
                        <i class="bi bi-chat-dots me-1"></i> Chat Admin
                    </a>
                    <span class="pill">🛣️ <b>{{ $pemesanan->jalur->nama_jalur }}</b></span>
                    <span class="pill">📅 <b>{{ $pemesanan->tanggal_pendakian->format('d M Y') }}</b></span>
                    <span class="pill">👥 <b>{{ $pemesanan->jumlah_anggota }}</b> orang</span>
                </div>
            </div>
    </div>

    <div class="row g-3">
        {{-- LEFT: DETAIL --}}
        <div class="col-lg-5">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="mb-0 fw-bold">Ringkasan</h5>
                        <a href="{{ route('pemesanan.index') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
                            ← Kembali
                        </a>
                    </div>

                    <div class="kv">
                        <div class="k">Jalur</div>
                        <div class="v">{{ $pemesanan->jalur->nama_jalur }}</div>
                    </div>
                    <div class="kv">
                        <div class="k">Tanggal Pendakian</div>
                        <div class="v">{{ $pemesanan->tanggal_pendakian->format('d M Y') }}</div>
                    </div>
                    <div class="kv">
                        <div class="k">Ketua</div>
                        <div class="v">{{ $pemesanan->nama_ketua }}</div>
                    </div>
                    <div class="kv">
                        <div class="k">Jumlah Pendaki</div>
                        <div class="v">{{ $pemesanan->jumlah_anggota }}</div>
                    </div>
                    <div class="kv">
                        <div class="k">Total</div>
                        <div class="v">Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</div>
                    </div>
                    <div class="kv">
                        <div class="k">Metode Pembayaran</div>
                        <div class="v">
                            {{ $pemesanan->metode_pembayaran === 'online_tf' ? 'Transfer (Online)' : 'Bayar di Basecamp (Offline)' }}
                        </div>
                    </div>

                    <div class="mt-3 d-flex flex-wrap gap-2">
                        {{-- Verifikasi --}}
                        @php
                            $veri = $pemesanan->status_verifikasi;
                            $veriColor =
                                $veri === 'approved' ? 'success' : ($veri === 'rejected' ? 'danger' : 'warning');
                        @endphp
                        <span class="badge text-bg-{{ $veriColor }} badge-soft">
                            VERIFIKASI: {{ strtoupper($veri) }}
                        </span>

                        {{-- Pendakian --}}
                        @php
                            $pd = $pemesanan->status_pendakian;
                            $pdColor =
                                $pd === 'sedang_mendaki'
                                    ? 'primary'
                                    : ($pd === 'sudah_kembali'
                                        ? 'success'
                                        : 'secondary');
                        @endphp
                        <span class="badge text-bg-{{ $pdColor }} badge-soft">
                            PENDAKIAN: {{ strtoupper($pd) }}
                        </span>

                        {{-- Pembayaran --}}
                        @php $pay = $pemesanan->status_pembayaran ?? null; @endphp
                        @if ($pay)
                            <span
                                class="badge text-bg-{{ $pay === 'paid' ? 'success' : ($pay === 'submitted' ? 'info' : 'secondary') }} badge-soft">
                                BAYAR: {{ strtoupper($pay) }}
                            </span>
                        @endif
                    </div>

                    {{-- KODE BOOKING --}}
                    @if ($pemesanan->status_verifikasi === 'approved' && $pemesanan->kode_booking)
                        <div class="code-box mt-3">
                            <div class="fw-bold mb-1">✅ Kode Booking</div>
                            <div class="code-text">{{ $pemesanan->kode_booking }}</div>
                            <div class="text-muted small">
                                Tunjukkan kode ini saat check-in di basecamp untuk proses redeem.
                            </div>
                        </div>
                    @endif

                    {{-- QR CODE --}}
                    <div class="mt-3 text-center">
                        <div class="fw-bold mb-2">📱 Scan QR Code untuk Akses di HP</div>
                        <img src="{{ $qrCode }}" alt="QR Code" style="max-width: 150px; height: auto;">
                        <div class="text-muted small mt-1">
                            Scan kode QR ini dengan kamera HP untuk membuka halaman detail pemesanan.
                        </div>
                    </div>

                    {{-- REJECT --}}
                    @if ($pemesanan->status_verifikasi === 'rejected' && $pemesanan->reject_reason)
                        <div class="alert alert-danger mt-3">
                            <div class="fw-bold mb-1">❌ Ditolak</div>
                            <div>{{ $pemesanan->reject_reason }}</div>
                        </div>
                    @endif

                    {{-- PEMBAYARAN SECTION --}}
                    @if ($pemesanan->metode_pembayaran === 'online_tf')
                        <div class="alert alert-info mt-3">
                            <div class="fw-bold mb-1">💳 Instruksi Transfer</div>
                            <div class="small">Transfer ke: <b>BCA,BRI,DANA 1234567890 a/n Basecamp Buthak</b> </div>
                            <div class="small">Setelah transfer, upload bukti pembayaran disini untuk diverifikasi admin.</div>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <a class="btn btn-gradient" href="{{ route('pemesanan.bayar', $pemesanan->id) }}">
                                Upload Bukti
                            </a>
                            @if ($pemesanan->bukti_bayar_path)
                                <a class="btn btn-outline-secondary rounded-pill" target="_blank"
                                    href="{{ asset('storage/' . $pemesanan->bukti_bayar_path) }}">
                                    Lihat Bukti
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-warning mt-3">
                            <div class="fw-bold mb-1">🏕️ Pembayaran Offline</div>
                            <div class="small">
                                Silakan datang ke basecamp dan lakukan pembayaran saat check-in dengan menunjukkan kode
                                booking.
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- RIGHT: DAFTAR PENDAKI --}}
        <div class="col-lg-7">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="mb-0 fw-bold">Daftar Pendaki</h5>
                        <span class="text-muted small">Total: <b>{{ $pemesanan->pendakis->count() }}</b> orang</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th style="width:70px;">No</th>
                                    <th style="width:120px;">Peran</th>
                                    <th>Nama</th>
                                    <th style="width:180px;">NIK</th>
                                    <th style="width:120px;">KTP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp

                                {{-- Ketua selalu di atas --}}
                                @if ($ketua)
                                    <tr>
                                        <td class="text-center">{{ $no++ }}</td>
                                        <td class="text-center">
                                            <span class="badge text-bg-primary rounded-pill">KETUA</span>
                                        </td>
                                        <td class="fw-semibold">{{ $ketua->nama }}</td>
                                        <td>{{ $ketua->nik }}</td>
                                        <td class="text-center">
                                            <a class="btn btn-sm btn-outline-primary rounded-pill" target="_blank"
                                                href="{{ asset('storage/' . $ketua->pivot->ktp_path) }}">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @endif

                                {{-- Anggota setelah ketua --}}
                                @foreach ($anggota as $d)
                                    <tr>
                                        <td class="text-center">{{ $no++ }}</td>
                                        <td class="text-center">
                                            <span class="badge text-bg-secondary rounded-pill">
                                                {{ strtoupper($d->pivot->peran) }}
                                            </span>
                                        </td>
                                        <td class="fw-semibold">{{ $d->nama }}</td>
                                        <td>{{ $d->nik }}</td>
                                        <td class="text-center">
                                            <a class="btn btn-sm btn-outline-primary rounded-pill" target="_blank"
                                                href="{{ asset('storage/' . $d->pivot->ktp_path) }}">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                                {{-- Jika kosong sama sekali --}}
                                @if (!$ketua && $anggota->count() === 0)
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-5">
                                            Tidak ada data pendaki.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2 text-muted small">
                        * Pastikan data pendaki sesuai identitas. Jika ada kesalahan, hubungi admin basecamp.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
