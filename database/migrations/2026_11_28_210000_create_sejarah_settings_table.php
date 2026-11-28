<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sejarah_settings')) {
            Schema::create('sejarah_settings', function (Blueprint $table) {
                $table->id();
                $table->string('label_seksi')->nullable();
                $table->string('judul_utama')->nullable();
                $table->string('judul_sorotan')->nullable();
                $table->text('paragraf_1')->nullable();
                $table->text('paragraf_2')->nullable();
                $table->string('komitmen_judul')->nullable();
                $table->string('komitmen_subjudul')->nullable();
                $table->text('komitmen_deskripsi')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sejarah_settings');
    }
};
