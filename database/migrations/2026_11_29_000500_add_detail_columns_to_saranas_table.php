<?php

use App\Models\Sarana;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan kolom slug, konten, gambar, galeri (idempotent)
        Sarana::ensureColumns();
    }

    public function down(): void
    {
        // Kolom dibiarkan agar data tidak hilang
    }
};
