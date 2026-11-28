<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SejarahSetting extends Model
{
    use HasFactory;

    protected $table = 'sejarah_settings';

    protected $fillable = [
        'label_seksi',
        'judul_utama',
        'judul_sorotan',
        'paragraf_1',
        'paragraf_2',
        'komitmen_judul',
        'komitmen_subjudul',
        'komitmen_deskripsi',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'label_seksi'        => 'Jejak Langkah PLD UIS',
            'judul_utama'        => 'Perjalanan Berkelanjutan',
            'judul_sorotan'      => 'Mewujudkan Kampus Inklusif',
            'paragraf_1'         => 'Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina didirikan sebagai unit kelembagaan strategis yang berfokus memberikan pendampingan akademik, advokasi, fasilitasi akomodasi yang layak, serta layanan psikologis bagi sivitas akademika berkebutuhan khusus.',
            'paragraf_2'         => 'Berlandaskan amanat Undang-Undang No. 8 Tahun 2016 tentang Penyandang Disabilitas dan Permenristekdikti No. 46 Tahun 2017 tentang Pendidikan Khusus dan Pendidikan Layanan Khusus di Perguruan Tinggi, PLD UIS berkomitmen menghadirkan iklim kampus yang ramah, aksesibel, dan berkesetaraan tanpa diskriminasi.',
            'komitmen_judul'     => 'Komitmen Pendidikan Inklusif Terpadu',
            'komitmen_subjudul'  => 'Aksesibilitas, Kesetaraan & Kemandirian',
            'komitmen_deskripsi' => 'Setiap fase perkembangan PLD UIS diarahkan untuk memperkuat mutu pendampingan belajar, penyediaan teknologi asistif, pelatihan juru bahasa isyarat, serta membangun budaya empati civitas akademika UIS.',
        ];
    }

    public static function current(): self
    {
        try {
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
        } catch (\Throwable $e) {
            return new static(static::defaultAttributes());
        }

        $setting = static::first();
        if (!$setting) {
            $setting = static::create(static::defaultAttributes());
        }

        return $setting;
    }
}
