<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jalurs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jalur', 150);
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['open','closed'])->default('open');
            $table->integer('harga')->default(0); // harga per orang
            $table->timestamps();

            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jalurs');
    }
};