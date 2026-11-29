<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class VolunteerSetting extends Model
{
    protected $table = 'volunteer_settings';

    protected $fillable = [
        'hero_judul',
        'hero_sorotan',
        'badge_label',
        'judul_utama',
        'deskripsi_utama',
        'manfaat_1_icon',
        'manfaat_1_judul',
        'manfaat_1_deskripsi',
        'manfaat_2_icon',
        'manfaat_2_judul',
        'manfaat_2_deskripsi',
        'manfaat_3_icon',
        'manfaat_3_judul',
        'manfaat_3_deskripsi',
        'manfaat_4_icon',
        'manfaat_4_judul',
        'manfaat_4_deskripsi',
        'form_judul',
        'form_deskripsi',
    ];

    public static function defaults(): array
    {
        return [
            'hero_judul'          => 'Program Volunteer',
            'hero_sorotan'        => 'Relawan Inklusif',
            'badge_label'         => 'Mengapa Bergabung Bersama Kami?',
            'judul_utama'         => 'Peran Mulia Bersama PLD UIS',
            'deskripsi_utama'     => 'Relawan PLD adalah sahabat belajar yang mendampingi mahasiswa disabilitas dalam aktivitas akademik dan kehidupan kampus sehari-hari.',
            'manfaat_1_icon'      => 'bi-journal-check',
            'manfaat_1_judul'     => 'Pelatihan BISINDO & Etika',
            'manfaat_1_deskripsi' => 'Mendapatkan kursus intensif Bahasa Isyarat Indonesia dan pedoman etika interaksi inklusif berstandar nasional.',
            'manfaat_2_icon'      => 'bi-award-fill',
            'manfaat_2_judul'     => 'Sertifikat & SKPI Resmi',
            'manfaat_2_deskripsi' => 'Pengakuan resmi kontribusi sosial dari Rektorat UIS sebagai poin Surat Keterangan Pendamping Ijazah (SKPI).',
            'manfaat_3_icon'      => 'bi-person-hearts',
            'manfaat_3_judul'     => 'Relasi & Empati Nyata',
            'manfaat_3_deskripsi' => 'Membangun kepedulian sosial, keterampilan komunikasi interpersonal, dan jejaring sahabat lintas fakultas.',
            'manfaat_4_icon'      => 'bi-pencil-square',
            'manfaat_4_judul'     => 'Akomodasi & Jam Belajar',
            'manfaat_4_deskripsi' => 'Penyesuaian jadwal pendampingan yang fleksibel mengikuti jam luang dan jadwal kuliah relawan.',
            'form_judul'          => 'Formulir Pendaftaran Volunteer PLD',
            'form_deskripsi'      => 'Lengkapi data diri Anda di bawah ini. Tim Pusat Layanan Disabilitas akan segera menghubungi Anda untuk tahap seleksi dan wawancara.',
        ];
    }

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('volunteer_settings')) {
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
        } catch (\Throwable $e) {
            // Abaikan error schema
        }
    }

    public static function current(): self
    {
        static::ensureTable();

        try {
            $setting = static::first();
            if (!$setting) {
                $setting = static::create(static::defaults());
            }
            return $setting;
        } catch (\Throwable $e) {
            return new static(static::defaults());
        }
    }
}
