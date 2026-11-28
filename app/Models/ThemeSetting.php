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
     * Definisi default urutan dan status 8 section utama di beranda PLD UIS.
     */
    public static function defaultSections(): array
    {
        return [
            [
                'key' => 'hero_section',
                'name' => 'Hero Section',
                'desc' => 'Banner utama pengenalan Pusat Layanan Disabilitas dan akses cepat permohonan layanan',
                'icon' => 'bi-image',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'key' => 'tentang_uld',
                'name' => 'Tentang PLD Universitas Ibnu Sina',
                'desc' => 'Pengenalan singkat Pusat Layanan Disabilitas Universitas Ibnu Sina tepat di bawah Hero Section',
                'icon' => 'bi-info-circle-fill',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'key' => 'layanan_utama',
                'name' => 'Layanan Utama',
                'desc' => 'Pendampingan mahasiswa, Asesmen kebutuhan, Teknologi asistif, serta Konsultasi dan pengaduan',
                'icon' => 'bi-person-check-fill',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'key' => 'profil_uld',
                'name' => 'Profil',
                'desc' => 'Sejarah pembentukan, Visi dan misi, serta Struktur organisasi PLD',
                'icon' => 'bi-building',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'key' => 'fasilitas_aksesibilitas',
                'name' => 'Fasilitas dan Aksesibilitas Kampus',
                'desc' => 'Sarana prasarana dan fasilitas aksesibilitas fisik maupun digital ramah disabilitas di kampus',
                'icon' => 'bi-universal-access-circle',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'key' => 'program_kegiatan',
                'name' => 'Program Kerja dan Kegiatan',
                'desc' => 'Dokumentasi kegiatan, pelatihan, sosialisasi, pendampingan, dan kolaborasi inklusif',
                'icon' => 'bi-briefcase-fill',
                'is_active' => true,
                'order' => 6,
            ],
            [
                'key' => 'data_statistik',
                'name' => 'Data dan Statistik',
                'desc' => 'Informasi agregat jumlah mahasiswa disabilitas, kategori kebutuhan dukungan, program, dan perkembangan layanan',
                'icon' => 'bi-bar-chart-line-fill',
                'is_active' => true,
                'order' => 7,
            ],
            [
                'key' => 'berita_informasi',
                'name' => 'Berita dan Informasi',
                'desc' => 'Kegiatan terbaru, pengumuman, kebijakan, serta informasi akademik inklusif',
                'icon' => 'bi-newspaper',
                'is_active' => true,
                'order' => 8,
            ],
            [
                'key' => 'hubungi_uld',
                'name' => 'Kontak & Permohonan Layanan',
                'desc' => 'Alamat, email, telepon, jam operasional, dan formulir permohonan layanan PLD',
                'icon' => 'bi-telephone-fill',
                'is_active' => true,
                'order' => 9,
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
        } else {
            $savedKeys = is_array($setting->sections_order) ? array_column($setting->sections_order, 'key') : [];
            if (strtoupper((string) $setting->header_bg_color) === '#56823D') {
                $defaults = static::defaultAttributes();
                unset($defaults['header_logo']);
                $setting->update($defaults);
            } elseif (!in_array('layanan_utama', $savedKeys, true) || !in_array('tentang_uld', $savedKeys, true)) {
                $setting->update(['sections_order' => static::defaultSections()]);
            }

            try {
                if (Schema::hasTable('layanans')) {
                    $firstLayanan = \App\Models\Layanan::orderBy('urutan')->first();
                    if (!$firstLayanan || $firstLayanan->dasar_hukum !== 'Permendikbudristek 48/2023' || \App\Models\Layanan::where('dasar_hukum', 'like', '%ULD%')->exists()) {
                        (new \Database\Seeders\LayananSeeder())->run();
                    }
                }
                if (Schema::hasTable('abouts')) {
                    $firstAbout = \App\Models\About::first();
                    if (!$firstAbout || str_contains((string) $firstAbout->judul_profil, 'Unit Layanan Disabilitas')) {
                        (new \Database\Seeders\AboutSeeder())->run();
                    }
                }
                if (Schema::hasTable('saranas') && \App\Models\Sarana::count() === 0) {
                    (new \Database\Seeders\SaranaSeeder())->run();
                }
                if (Schema::hasTable('visi_misis') && \App\Models\VisiMisi::count() === 0) {
                    (new \Database\Seeders\VisiMisiSeeder())->run();
                }
                if (Schema::hasTable('struktur_organisasis')) {
                    \App\Models\StrukturOrganisasi::current();
                }
                if (Schema::hasTable('program_kerjas')) {
                    $firstProker = \App\Models\ProgramKerja::orderBy('urutan')->first();
                    if (!$firstProker || $firstProker->kategori === 'Bidang Pengembangan Relawan' || \App\Models\ProgramKerja::where('penanggung_jawab', 'like', '%ULD%')->exists()) {
                        (new \Database\Seeders\ProgramKerjaSeeder())->run();
                    }
                }
            } catch (\Throwable $e) {
                // Ignore if tables are not ready
            }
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
