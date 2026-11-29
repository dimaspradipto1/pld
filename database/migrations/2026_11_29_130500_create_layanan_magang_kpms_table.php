<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('layanan_magang_kpms')) {
            return;
        }

        Schema::create('layanan_magang_kpms', function (Blueprint $table) {
            $table->id();
            $table->string('hero_judul')->nullable();
            $table->string('hero_sorotan')->nullable();
            $table->string('judul_utama')->nullable();
            $table->text('deskripsi_pengantar')->nullable();
            $table->longText('konten_lengkap')->nullable();
            $table->string('image')->nullable();
            $table->json('galeri_images')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_magang_kpms');
    }
};
