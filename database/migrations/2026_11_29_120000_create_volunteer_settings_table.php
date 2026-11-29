<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('volunteer_settings')) {
            return;
        }

        Schema::create('volunteer_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_judul')->nullable();
            $table->string('hero_sorotan')->nullable();
            $table->string('badge_label')->nullable();
            $table->string('judul_utama')->nullable();
            $table->text('deskripsi_utama')->nullable();
            for ($i = 1; $i <= 4; $i++) {
                $table->string("manfaat_{$i}_icon")->nullable();
                $table->string("manfaat_{$i}_judul")->nullable();
                $table->text("manfaat_{$i}_deskripsi")->nullable();
            }
            $table->string('form_judul')->nullable();
            $table->text('form_deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_settings');
    }
};
