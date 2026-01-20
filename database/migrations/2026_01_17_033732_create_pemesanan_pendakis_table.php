<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemesanan_pendaki', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanans')->cascadeOnDelete();
            $table->foreignId('pendaki_id')->constrained('pendakis')->cascadeOnDelete();

            $table->enum('peran', ['ketua', 'anggota'])->default('anggota');

            // foto KTP disimpan per booking (snapshot)
            $table->string('ktp_path');

            $table->timestamps();

            $table->unique(['pemesanan_id', 'pendaki_id']);
            $table->index(['peran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_pendaki');
    }
};
