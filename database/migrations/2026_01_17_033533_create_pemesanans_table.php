<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('jalur_id')->constrained('jalurs')->cascadeOnDelete();

            $table->date('tanggal_pendakian');
            $table->integer('jumlah_anggota');
            $table->string('nama_ketua');

            $table->integer('harga_satuan')->default(0);
            $table->integer('total_bayar')->default(0);

            $table->enum('metode_pembayaran', ['online_tf', 'offline_basecamp'])->default('online_tf');
            $table->enum('status_pembayaran', ['unpaid', 'submitted', 'paid'])->default('unpaid');
            $table->enum('status_verifikasi', ['pending', 'approved', 'rejected'])->default('pending');

            $table->enum('status_pendakian', ['belum_naik', 'sedang_mendaki', 'sudah_kembali'])->default('belum_naik');

            $table->string('bukti_bayar_path')->nullable();
            $table->timestamp('bukti_bayar_uploaded_at')->nullable();

            $table->string('kode_booking', 32)->nullable()->unique();

            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('reject_reason')->nullable();

            $table->foreignId('checkin_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('checkin_at')->nullable();

            $table->foreignId('checkout_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('checkout_at')->nullable();

            $table->timestamps();

            // INDEX (nama pendek biar ga kena limit MySQL)
            $table->index(['tanggal_pendakian'], 'idx_pms_tgl');
            $table->index(['status_verifikasi', 'status_pembayaran', 'status_pendakian'], 'idx_pms_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
