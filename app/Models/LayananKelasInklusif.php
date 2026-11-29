<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LayananKelasInklusif extends Model
{
    protected $table = 'layanan_kelas_inklusifs';

    protected $fillable = [
        'hero_judul',
        'hero_sorotan',
        'judul_utama',
        'deskripsi_pengantar',
        'konten_lengkap',
        'image',
        'galeri_images',
    ];

    protected $casts = [
        'galeri_images' => 'array',
    ];

    public static function defaults(): array
    {
        return [
            'hero_judul'          => 'Layanan Kelas Inklusif',
            'hero_sorotan'        => 'Pedoman Pembelajaran Adaptif',
            'judul_utama'         => 'Layanan Kelas Inklusif',
            'deskripsi_pengantar' => '<p>Kebutuhan belajar setiap mahasiswa dapat berbeda meskipun ragam disabilitasnya sama. Pengajar dianjurkan menanyakan kebutuhan spesifik pada awal semester. Secara umum, PLD memfasilitasi bagi yang membutuhkan. Pedoman pembelajaran per kelompok hambatan sebagai berikut.</p>',
            'konten_lengkap'      => '<h5 class="fw-bold mb-2" style="color: #173B65;">1. Tuna Rungu</h5>'
                . '<ol type="a" class="mb-4">'
                . '<li class="mb-1">Tempat duduk di baris depan dan dekat pengajar, posisi wajah pengajar menghadap mahasiswa saat berbicara.</li>'
                . '<li class="mb-1">Satu pembicara setiap giliran. Atur diskusi agar tidak tumpang tindih.</li>'
                . '<li class="mb-1">Instruksi penting ditulis singkat di papan. Eja istilah baru.</li>'
                . '<li class="mb-1">Beri ringkasan poin utama setelah pertemuan atau sebelum kuis.</li>'
                . '<li class="mb-1">Izinkan perekaman suara untuk keperluan belajar sesuai kebijakan kelas.</li>'
                . '<li class="mb-1">Kurangi kebisingan kelas. Tutup pintu saat perkuliahan, matikan sumber bunyi yang tidak perlu.</li>'
                . '<li>Konfirmasi pemahaman dengan pertanyaan singkat. Beri waktu tambahan jika diperlukan pada kuis atau tugas di kelas.</li>'
                . '</ol>'
                . '<h5 class="fw-bold mb-2" style="color: #173B65;">2. Tuna Daksa</h5>'
                . '<ol type="a" class="mb-4">'
                . '<li class="mb-1">Tata ruang memberi ruang gerak kursi roda atau alat bantu jalan. Sediakan jalur masuk yang lapang serta meja dengan ruang kaki yang cukup.</li>'
                . '<li class="mb-1">Toleransi keterlambatan antarsesi bila perpindahan kelas memerlukan waktu lebih lama.</li>'
                . '<li class="mb-1">Praktikum dan aktivitas lapangan diadaptasi. Jika lokasi tidak aksesibel, berikan tugas pengganti yang setara.</li>'
                . '<li class="mb-1">Izinkan pencatatan menggunakan perangkat atau pendamping pencatat.</li>'
                . '<li class="mb-1">Pada evaluasi, sediakan waktu tambahan, istirahat singkat bila perlu, atau opsi ujian lisan dan tugas rumah yang setara standar akademik.</li>'
                . '<li>Letakkan bahan ajar dan alat praktik pada ketinggian yang mudah dijangkau.</li>'
                . '</ol>'
                . '<h5 class="fw-bold mb-2" style="color: #173B65;">3. Tuna Grahita</h5>'
                . '<ol type="a" class="mb-0">'
                . '<li class="mb-1">Jelaskan tujuan belajar di awal pertemuan. Gunakan instruksi langkah demi langkah.</li>'
                . '<li class="mb-1">Pecah tugas besar menjadi beberapa tahapan dengan tenggat yang jelas.</li>'
                . '<li class="mb-1">Berikan contoh pekerjaan yang sudah jadi sebagai acuan kualitas.</li>'
                . '<li class="mb-1">Sediakan rubrik penilaian yang sederhana dan transparan sebelum tugas diberikan.</li>'
                . '<li class="mb-1">Lakukan pengecekan pemahaman singkat di akhir sesi.</li>'
                . '<li>Berikan waktu tambahan untuk kuis atau tugas bila dibutuhkan, serta kesempatan konsultasi terjadwal dengan durasi singkat dan rutin.</li>'
                . '</ol>',
            'image'               => null,
            'galeri_images'       => null,
        ];
    }

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('layanan_kelas_inklusifs')) {
                Schema::create('layanan_kelas_inklusifs', function (Blueprint $table) {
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
        } catch (\Throwable $e) {
            // Abaikan error schema
        }
    }

    public static function current(): self
    {
        static::ensureTable();

        try {
            $row = static::first();
            if (!$row) {
                $row = static::create(static::defaults());
            }
            return $row;
        } catch (\Throwable $e) {
            return new static(static::defaults());
        }
    }
}
