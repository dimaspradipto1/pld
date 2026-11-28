<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ThemeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'header_bg_color',
        'header_text_color',
        'header_active_bg_color',
        'header_active_text_color',
        'header_login_bg_color',
        'header_login_text_color',
        'header_lang_bg_color',
        'header_lang_text_color',
        'header_shadow_color',
        'header_is_sticky',
        'header_logo',
        'header_title',
        'header_subtitle',
        'mobile_panel_bg_color',
        'mobile_panel_border_color',
        'mobile_item_bg_color',
        'mobile_item_text_color',
        'mobile_active_bg_color',
        'mobile_active_text_color',
        'mobile_dropdown_bg_color',
        'mobile_dropdown_text_color',
        'mobile_hamburger_bg_color',
        'mobile_hamburger_icon_color',
        'topbar_bg_color',
        'topbar_text_color',
        'topbar_social_bg_color',
        'topbar_social_text_color',
        'accent_color',
        'sections_order',
        'footer_bg_color',
        'footer_text_color',
        'footer_heading_color',
        'footer_border_top_color',
        'footer_link_color',
        'footer_link_hover_color',
        'footer_social_bg_color',
        'footer_social_text_color',
        'footer_description',
        'footer_copyright',
    ];

    protected $casts = [
        'sections_order' => 'array',
        'header_is_sticky' => 'boolean',
    ];

    /**
     * Definisi default urutan dan status seluruh section di beranda PLD UIS.
     */
    public static function defaultSections(): array
    {
        return [
            [
                'key' => 'hero_banner',
                'name' => 'Banner Hero Promosi',
                'desc' => 'Slider carousel banner promosi utama di bagian paling atas beranda',
                'icon' => 'bi-image',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'key' => 'profil_sambutan',
                'name' => 'Profil Singkat & Sambutan Pimpinan',
                'desc' => 'Informasi profil singkat PLD UIS dan kutipan sambutan Kepala PLD',
                'icon' => 'bi-person-badge',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'key' => 'statistik',
                'name' => 'Statistik & Data Layanan PLD',
                'desc' => 'Ringkasan angka statistik mahasiswa disabilitas, layanan, dan pendamping',
                'icon' => 'bi-bar-chart-line-fill',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'key' => 'layanan',
                'name' => 'Layanan Pendampingan & Konseling',
                'desc' => 'Daftar kartu layanan pendampingan akademik, konseling, dan akomodasi',
                'icon' => 'bi-person-raised-hand',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'key' => 'fasilitas',
                'name' => 'Fasilitas & Resource Center Inklusif',
                'desc' => 'Sarana prasarana dan teknologi asistif ramah disabilitas',
                'icon' => 'bi-universal-access-circle',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'key' => 'program_kerja',
                'name' => 'Program Kerja Strategis PLD',
                'desc' => 'Daftar program kerja dan agenda aksi Pusat Layanan Disabilitas',
                'icon' => 'bi-briefcase-fill',
                'is_active' => true,
                'order' => 6,
            ],
            [
                'key' => 'volunteer',
                'name' => 'Program Volunteer & Relawan Inklusif',
                'desc' => 'Banner ajakan pendaftaran relawan pendamping mahasiswa disabilitas',
                'icon' => 'bi-people-fill',
                'is_active' => true,
                'order' => 7,
            ],
            [
                'key' => 'prestasi',
                'name' => 'Prestasi Mahasiswa',
                'desc' => 'Showcase pencapaian dan prestasi mahasiswa di berbagai tingkat',
                'icon' => 'bi-trophy-fill',
                'is_active' => true,
                'order' => 8,
            ],
            [
                'key' => 'ormawa',
                'name' => 'Organisasi & Kegiatan Mahasiswa',
                'desc' => 'Daftar organisasi kemahasiswaan dan komunitas inklusif kampus',
                'icon' => 'bi-diagram-3-fill',
                'is_active' => true,
                'order' => 9,
            ],
            [
                'key' => 'galeri',
                'name' => 'Galeri Dokumentasi & Kegiatan',
                'desc' => 'Dokumentasi visual kegiatan workshop, pelatihan BISINDO, dan kampus',
                'icon' => 'bi-images',
                'is_active' => true,
                'order' => 10,
            ],
            [
                'key' => 'testimoni',
                'name' => 'Testimoni Mahasiswa & Relawan',
                'desc' => 'Kesan, pesan, dan pengalaman mahasiswa serta alumni bersama PLD UIS',
                'icon' => 'bi-chat-quote-fill',
                'is_active' => true,
                'order' => 11,
            ],
            [
                'key' => 'berita',
                'name' => 'Berita, Pengumuman & Agenda',
                'desc' => 'Artikel berita terbaru, pengumuman, agenda, dan rubrik Intelek Tuli',
                'icon' => 'bi-newspaper',
                'is_active' => true,
                'order' => 12,
            ],
            [
                'key' => 'pmb_banner',
                'name' => 'Banner Penerimaan Mahasiswa Baru (PMB)',
                'desc' => 'Informasi gelombang pendaftaran mahasiswa baru jalur inklusif',
                'icon' => 'bi-mortarboard-fill',
                'is_active' => true,
                'order' => 13,
            ],
            [
                'key' => 'layanan_terkait',
                'name' => 'Sistem & Layanan Terkait',
                'desc' => 'Akses cepat ke portal SIAKAD, SINERGI, EDLINK, SINTA, dan BIMA',
                'icon' => 'bi-collection-play-fill',
                'is_active' => true,
                'order' => 14,
            ],
            [
                'key' => 'mitra',
                'name' => 'Mitra Kerjasama Inklusi & Komunitas',
                'desc' => 'Slider logo mitra kerjasama industri, komunitas disabilitas, dan instansi',
                'icon' => 'bi-building-check',
                'is_active' => true,
                'order' => 15,
            ],
            [
                'key' => 'faq',
                'name' => 'Tanya Jawab (FAQ)',
                'desc' => 'Pertanyaan yang sering diajukan seputar layanan dan fasilitas PLD UIS',
                'icon' => 'bi-question-circle-fill',
                'is_active' => true,
                'order' => 16,
            ],
        ];
    }

    /**
     * Nilai default standar awal PLD UIS (PA – Professional Accessibility).
     */
    public static function defaultAttributes(): array
    {
        return [
            'header_logo' => null,
            'header_title' => 'PUSAT LAYANAN DISABILITAS',
            'header_subtitle' => 'UNIVERSITAS IBNU SINA',
            'header_bg_color' => '#173B65',
            'header_text_color' => '#ffffff',
            'header_active_bg_color' => '#2563A6',
            'header_active_text_color' => '#F2C14E',
            'header_login_bg_color' => '#2563A6',
            'header_login_text_color' => '#ffffff',
            'header_lang_bg_color' => '#F2C14E',
            'header_lang_text_color' => '#173B65',
            'header_shadow_color' => '#173B65',
            'header_is_sticky' => true,
            'mobile_panel_bg_color' => '#0F2947',
            'mobile_panel_border_color' => '#2563A6',
            'mobile_item_bg_color' => '#173B65',
            'mobile_item_text_color' => '#ffffff',
            'mobile_active_bg_color' => '#2563A6',
            'mobile_active_text_color' => '#F2C14E',
            'mobile_dropdown_bg_color' => '#0B1F36',
            'mobile_dropdown_text_color' => '#EAF2FA',
            'mobile_hamburger_bg_color' => '#2563A6',
            'mobile_hamburger_icon_color' => '#ffffff',
            'topbar_bg_color' => '#0F2947',
            'topbar_text_color' => '#ffffff',
            'topbar_social_bg_color' => '#2563A6',
            'topbar_social_text_color' => '#ffffff',
            'accent_color' => '#168C83',
            'sections_order' => static::defaultSections(),
            'footer_bg_color' => '#173B65',
            'footer_text_color' => '#ffffff',
            'footer_heading_color' => '#F2C14E',
            'footer_border_top_color' => '#F2C14E',
            'footer_link_color' => '#ffffff',
            'footer_link_hover_color' => '#F2C14E',
            'footer_social_bg_color' => '#2563A6',
            'footer_social_text_color' => '#ffffff',
            'footer_description' => 'Pusat Layanan Disabilitas Universitas Ibnu Sina berdedikasi mewujudkan ekosistem pendidikan tinggi yang inklusif, ramah, aksesibel, dan berkeadilan bagi seluruh mahasiswa disabilitas.',
            'footer_copyright' => '© ' . date('Y') . ' PLD — Pelayanan Disabilitas. All rights reserved.',
        ];
    }

    /**
     * Dapatkan instance setting tunggal (singleton pattern) dengan fallback aman.
     */
    public static function current(): self
    {
        try {
            if (!Schema::hasTable('theme_settings')) {
                Schema::create('theme_settings', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->string('header_bg_color', 30)->default('#173B65');
                    $table->string('header_text_color', 30)->default('#ffffff');
                    $table->string('header_active_bg_color', 30)->default('#2563A6');
                    $table->string('header_active_text_color', 30)->default('#F2C14E');
                    $table->string('header_login_bg_color', 30)->default('#2563A6');
                    $table->string('header_login_text_color', 30)->default('#ffffff');
                    $table->string('header_lang_bg_color', 30)->nullable()->default('#F2C14E');
                    $table->string('header_lang_text_color', 30)->nullable()->default('#173B65');
                    $table->string('header_shadow_color', 30)->default('#173B65');
                    $table->boolean('header_is_sticky')->default(true);
                    $table->string('header_logo')->nullable();
                    $table->string('header_title')->nullable()->default('PUSAT LAYANAN DISABILITAS');
                    $table->string('header_subtitle')->nullable()->default('UNIVERSITAS IBNU SINA');
                    $table->string('mobile_panel_bg_color', 30)->nullable()->default('#0F2947');
                    $table->string('mobile_panel_border_color', 30)->nullable()->default('#2563A6');
                    $table->string('mobile_item_bg_color', 30)->nullable()->default('#173B65');
                    $table->string('mobile_item_text_color', 30)->nullable()->default('#ffffff');
                    $table->string('mobile_active_bg_color', 30)->nullable()->default('#2563A6');
                    $table->string('mobile_active_text_color', 30)->nullable()->default('#F2C14E');
                    $table->string('mobile_dropdown_bg_color', 30)->nullable()->default('#0B1F36');
                    $table->string('mobile_dropdown_text_color', 30)->nullable()->default('#EAF2FA');
                    $table->string('mobile_hamburger_bg_color', 30)->nullable()->default('#2563A6');
                    $table->string('mobile_hamburger_icon_color', 30)->nullable()->default('#ffffff');
                    $table->string('topbar_bg_color', 30)->default('#0F2947');
                    $table->string('topbar_text_color', 30)->default('#ffffff');
                    $table->string('topbar_social_bg_color', 30)->nullable()->default('#2563A6');
                    $table->string('topbar_social_text_color', 30)->nullable()->default('#ffffff');
                    $table->string('accent_color', 30)->default('#168C83');
                    $table->json('sections_order')->nullable();
                    $table->string('footer_bg_color', 30)->default('#173B65');
                    $table->string('footer_text_color', 30)->default('#ffffff');
                    $table->string('footer_heading_color', 30)->default('#F2C14E');
                    $table->string('footer_border_top_color', 30)->default('#F2C14E');
                    $table->string('footer_link_color', 30)->default('#ffffff');
                    $table->string('footer_link_hover_color', 30)->default('#F2C14E');
                    $table->string('footer_social_bg_color', 30)->default('#2563A6');
                    $table->string('footer_social_text_color', 30)->default('#ffffff');
                    $table->text('footer_description')->nullable();
                    $table->string('footer_copyright', 255)->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            return new static(static::defaultAttributes());
        }

        $setting = static::first();
        if (!$setting) {
            $setting = static::create(static::defaultAttributes());
        } elseif (strtoupper((string) $setting->header_bg_color) === '#56823D') {
            // Otomatis migrasikan tema hijau lama ke palet PA – Professional Accessibility (#173B65)
            $defaults = static::defaultAttributes();
            unset($defaults['header_logo'], $defaults['sections_order']);
            $setting->update($defaults);
        }
        return $setting;
    }

    public function getHeaderLangBgColorAttribute($value): string
    {
        return !empty($value) ? $value : '#F2C14E';
    }

    public function getHeaderLangTextColorAttribute($value): string
    {
        return !empty($value) ? $value : '#173B65';
    }

    /**
     * Dapatkan URL logo brand header dengan fallback aman ke logouis.png.
     */
    public function getLogoUrlAttribute(): string
    {
        $logo = $this->attributes['header_logo'] ?? null;
        if (!empty($logo)) {
            if (Storage::disk('public')->exists($logo)) {
                return asset('storage/' . $logo);
            }
            if (file_exists(public_path('storage/' . $logo))) {
                return asset('storage/' . $logo);
            }
        }
        return asset('assets/img/logouis.png');
    }

    /**
     * Dapatkan teks judul utama header dengan fallback default.
     */
    public function getHeaderTitleAttribute($value): string
    {
        return !empty($value) ? $value : 'PUSAT LAYANAN DISABILITAS';
    }

    /**
     * Dapatkan teks subjudul header dengan fallback default.
     */
    public function getHeaderSubtitleAttribute($value): string
    {
        return !empty($value) ? $value : 'UNIVERSITAS IBNU SINA';
    }

    /**
     * Cek apakah menggunakan logo kustom hasil upload.
     */
    public function hasCustomLogo(): bool
    {
        $logo = $this->attributes['header_logo'] ?? null;
        return !empty($logo) && Storage::disk('public')->exists($logo);
    }

    /**
     * Ambil array section yang sudah terurut dan sinkron dengan default sections.
     */
    public function getActiveSectionsList(): array
    {
        $defaults = static::defaultSections();
        $saved = is_array($this->sections_order) ? $this->sections_order : [];

        $savedMap = [];
        foreach ($saved as $idx => $item) {
            if (isset($item['key'])) {
                $savedMap[$item['key']] = [
                    'order' => $item['order'] ?? ($idx + 1),
                    'is_active' => isset($item['is_active']) ? (bool) $item['is_active'] : true,
                ];
            }
        }

        $merged = [];
        foreach ($defaults as $idx => $def) {
            $k = $def['key'];
            $order = isset($savedMap[$k]['order']) ? (float) $savedMap[$k]['order'] : (float) ($idx + 1);
            $isActive = isset($savedMap[$k]['is_active']) ? (bool) $savedMap[$k]['is_active'] : $def['is_active'];

            $merged[] = array_merge($def, [
                'order' => $order,
                'is_active' => $isActive,
            ]);
        }

        usort($merged, fn($a, $b) => $a['order'] <=> $b['order']);

        foreach ($merged as $i => &$item) {
            $item['order'] = $i + 1;
        }
        unset($item);

        return $merged;
    }
}
