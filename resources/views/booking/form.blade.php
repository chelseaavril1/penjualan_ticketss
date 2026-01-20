@extends('layouts.app')
@section('title', 'Booking - Form')

@section('content')
    <style>
        .hero-mini {
            background: linear-gradient(135deg, #0f1e64 0%, #4b67a2 100%);
            color: white;
            padding: 28px 22px;
            border-radius: 12px;
            margin-bottom: 18px;
            box-shadow: 0 10px 25px rgba(15, 30, 100, .18);
        }

        .card-soft {
            border: none;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .section-title {
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        .hint {
            color: rgba(255, 255, 255, .85);
        }

        .select-jalur {
            border-radius: 12px;
            padding: 12px 14px;
        }

        .jalur-preview {
            border: 1px solid #eef0f3;
            border-radius: 14px;
            padding: 14px;
            background: #fff;
        }

        .badge-open {
            background: rgba(40, 167, 69, .12);
            color: #198754;
            border: 1px solid rgba(40, 167, 69, .35);
            font-weight: 700;
        }

        .badge-closed {
            background: rgba(108, 117, 125, .12);
            color: #6c757d;
            border: 1px solid rgba(108, 117, 125, .35);
            font-weight: 700;
        }

        .info-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #f6f7fb;
            border: 1px solid #eef0f3;
            font-size: 13px;
        }

        .pay-card {
            border: 1px solid #eef0f3;
            border-radius: 14px;
            padding: 14px;
            background: #fff;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            cursor: pointer;
            height: 100%;
        }

        .pay-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, .08);
            border-color: rgba(102, 126, 234, .45);
        }

        .pay-card.active {
            border-color: rgba(102, 126, 234, .9);
            box-shadow: 0 12px 28px rgba(102, 126, 234, .16);
        }

        .pay-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: rgba(102, 126, 234, .12);
        }

        .summary-box {
            background: #0b173d;
            color: white;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 10px 25px rgba(11, 23, 61, .16);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            gap: 12px;
        }

        .summary-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .btn-next {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 999px;
            padding: 12px 22px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(102, 126, 234, .35);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .btn-next:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(102, 126, 234, .5);
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px 14px;
        }
    </style>

    {{-- HERO MINI --}}
    <div class="hero-mini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="section-title" style="font-size: 1.6rem;">🧾 Form Booking Pendakian</div>
                <div class="hint">Lengkapi data booking untuk Gunung Buthak. Lanjutkan ke input data pendaki.</div>
            </div>
            <div class="info-pill text-black">
                <div>Total Jalur Open:</div>
                <div class="fw-bold">{{ $jalurs->where('status', 'open')->count() }} Jalur</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- FORM --}}
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="mb-1 fw-bold">Detail Booking</h5>
                        <div class="text-muted small">Pilih jalur, tanggal, jumlah pendaki, lalu pilih metode pembayaran.
                        </div>
                    </div>

                    <form method="POST" action="{{ route('booking.form.post') }}" class="row g-3" id="bookingForm">
                        @csrf

                        {{-- Jalur --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Jalur Pendakian</label>

                            <select name="jalur_id" class="form-select select-jalur" required id="jalurSelect">
                                <option value="">- Pilih Jalur -</option>
                                @foreach ($jalurs as $j)
                                    <option value="{{ $j->id }}" data-harga="{{ (int) $j->harga }}"
                                        data-status="{{ $j->status }}" data-deskripsi="{{ e($j->deskripsi ?? '') }}"
                                        @selected(old('jalur_id', $flow['jalur_id'] ?? '') == $j->id)>
                                        {{ $j->nama_jalur }} — Rp {{ number_format($j->harga, 0, ',', '.') }}/org
                                    </option>
                                @endforeach
                            </select>

                            <div class="mt-3 jalur-preview" id="jalurPreview" style="display:none;">
                                <div class="d-flex align-items-start justify-content-between gap-3">
                                    <div>
                                        <div class="fw-bold" id="jalurNama">-</div>
                                        <div class="text-muted small" id="jalurDesc">-</div>
                                        <div class="mt-2 d-flex flex-wrap gap-2">
                                            <span class="badge rounded-pill" id="jalurStatusBadge">-</span>
                                            <span class="badge rounded-pill text-bg-light border">
                                                Harga: <b id="jalurHargaText">Rp 0</b> / orang
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-muted small">Estimasi Total</div>
                                        <div class="fw-bold" style="font-size: 1.2rem;" id="estTotalMini">Rp 0</div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-text">Pilih jalur yang sesuai. Jalur yang dipilih tidak dapat diubah setelah
                                booking dibuat.</div>
                        </div>

                        {{-- Tanggal + Jumlah --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Pendakian</label>
                            <input type="date" name="tanggal_pendakian" class="form-control" required
                                value="{{ old('tanggal_pendakian', $flow['tanggal_pendakian'] ?? '') }}">
                            <div class="form-text">Minimal hari ini atau setelahnya.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Pendaki</label>
                            <input type="number" name="jumlah_anggota" class="form-control" min="1" max="50"
                                required value="{{ old('jumlah_anggota', $flow['jumlah_anggota'] ?? 1) }}" id="jumlahInput">
                            <div class="form-text">Maksimal 50 orang per booking.</div>
                        </div>

                        {{-- Metode pembayaran (radio cards) --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>

                            @php
                                $met = old('metode_pembayaran', $flow['metode_pembayaran'] ?? 'online_tf');
                            @endphp

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="pay-card {{ $met === 'online_tf' ? 'active' : '' }}" for="pay_tf">
                                        <div class="d-flex gap-3">
                                            <div class="pay-icon">💳</div>
                                            <div>
                                                <div class="fw-bold">Transfer (Online)</div>
                                                <div class="text-muted small">
                                                    Upload bukti transfer, lalu admin verifikasi.
                                                </div>
                                                <div class="mt-2">
                                                    <span class="badge rounded-pill text-bg-light border">
                                                        Status: <b>Menunggu verifikasi</b>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <input class="form-check-input mt-3" type="radio" name="metode_pembayaran"
                                            id="pay_tf" value="online_tf" {{ $met === 'online_tf' ? 'checked' : '' }}
                                            required>
                                    </label>
                                </div>

                                <div class="col-md-6">
                                    <label class="pay-card {{ $met === 'offline_basecamp' ? 'active' : '' }}"
                                        for="pay_off">
                                        <div class="d-flex gap-3">
                                            <div class="pay-icon">🏕️</div>
                                            <div>
                                                <div class="fw-bold">Bayar di Basecamp (Offline)</div>
                                                <div class="text-muted small">
                                                    Kode booking langsung keluar untuk mempercepat pendataan.
                                                </div>
                                                <div class="mt-2">
                                                    <span class="badge rounded-pill text-bg-light border">
                                                        Kode: <b>Langsung aktif</b>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <input class="form-check-input mt-3" type="radio" name="metode_pembayaran"
                                            id="pay_off" value="offline_basecamp"
                                            {{ $met === 'offline_basecamp' ? 'checked' : '' }} required>
                                    </label>
                                </div>
                            </div>

                            <div class="form-text mt-2">
                                Offline = cocok untuk yang bayar langsung di basecamp. Online = cocok jika ingin verifikasi
                                sebelum hari H.
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-2">
                            <button class="btn btn-next text-white">
                                Lanjut Isi Data Pendaki →
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="col-lg-4">
            <div class="summary-box">
                <div class="fw-bold mb-2" style="font-size: 1.05rem;">Ringkasan Estimasi</div>

                <div class="summary-row">
                    <div class="opacity-75">Harga / Orang</div>
                    <div class="fw-semibold" id="sumHarga">Rp 0</div>
                </div>

                <div class="summary-row">
                    <div class="opacity-75">Jumlah Pendaki</div>
                    <div class="fw-semibold" id="sumJumlah">0</div>
                </div>

                <div class="summary-row">
                    <div class="opacity-75">Total Estimasi</div>
                    <div class="fw-bold" style="font-size: 1.15rem;" id="sumTotal">Rp 0</div>
                </div>

                <div class="mt-3 small opacity-75">
                    * Total bersifat estimasi berdasarkan harga jalur. Biaya parkir mengikuti kebijakan basecamp.
                </div>
            </div>

            <div class="mt-3 p-3 bg-white border rounded-3">
                <div class="fw-semibold mb-1">Catatan</div>
                <div class="text-muted small">
                    Setelah ini kamu akan mengisi <b>NIK</b> dan upload <b>foto KTP</b> untuk ketua & anggota.
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function() {
                const select = document.getElementById('jalurSelect');
                const jumlah = document.getElementById('jumlahInput');

                const preview = document.getElementById('jalurPreview');
                const nama = document.getElementById('jalurNama');
                const desc = document.getElementById('jalurDesc');
                const badge = document.getElementById('jalurStatusBadge');
                const hargaText = document.getElementById('jalurHargaText');
                const estMini = document.getElementById('estTotalMini');

                const sumHarga = document.getElementById('sumHarga');
                const sumJumlah = document.getElementById('sumJumlah');
                const sumTotal = document.getElementById('sumTotal');

                function rupiah(n) {
                    try {
                        return 'Rp ' + (Number(n || 0)).toLocaleString('id-ID');
                    } catch (e) {
                        return 'Rp ' + n;
                    }
                }

                function getSelectedHarga() {
                    const opt = select.options[select.selectedIndex];
                    if (!opt || !opt.dataset) return 0;
                    return parseInt(opt.dataset.harga || '0', 10);
                }

                function refresh() {
                    const opt = select.options[select.selectedIndex];
                    const jml = parseInt(jumlah.value || '0', 10);

                    const harga = getSelectedHarga();
                    const total = harga * (isNaN(jml) ? 0 : jml);

                    // summary
                    sumHarga.textContent = rupiah(harga);
                    sumJumlah.textContent = isNaN(jml) ? '0' : String(jml);
                    sumTotal.textContent = rupiah(total);

                    // preview
                    if (opt && opt.value) {
                        preview.style.display = '';
                        nama.textContent = opt.text.split('—')[0].trim();
                        desc.textContent = opt.dataset.deskripsi ? opt.dataset.deskripsi : 'Tidak ada deskripsi.';
                        hargaText.textContent = rupiah(harga);
                        estMini.textContent = rupiah(total);

                        const status = (opt.dataset.status || '').toLowerCase();
                        if (status === 'open') {
                            badge.className = 'badge rounded-pill badge-open';
                            badge.textContent = 'OPEN';
                        } else {
                            badge.className = 'badge rounded-pill badge-closed';
                            badge.textContent = 'CLOSED';
                        }
                    } else {
                        preview.style.display = 'none';
                    }
                }

                // payment cards active state
                document.querySelectorAll('input[name="metode_pembayaran"]').forEach(r => {
                    r.addEventListener('change', () => {
                        document.querySelectorAll('.pay-card').forEach(c => c.classList.remove('active'));
                        const label = document.querySelector(`label[for="${r.id}"]`);
                        if (label) label.classList.add('active');
                    });
                });

                select.addEventListener('change', refresh);
                jumlah.addEventListener('input', refresh);

                // initial
                refresh();
            })();
        </script>
    @endpush
@endsection
