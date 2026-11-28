<?php

namespace App\Http\Controllers;

use App\Models\ThemeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class ThemeSettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan tema header, footer, dan urutan section beranda.
     */
    public function index()
    {
        $setting = ThemeSetting::current();
        $sections = $setting->getActiveSectionsList();

        return view('pages.theme-setting.index', compact('setting', 'sections'));
    }

    /**
     * Simpan pembaruan warna header, footer, dan tata letak section beranda.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'header_logo' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:20480',
            'header_title' => 'nullable|string|max:100',
            'header_subtitle' => 'nullable|string|max:150',
            'remove_header_logo' => 'nullable',
            'header_bg_color' => 'required|string|max:30',
            'header_text_color' => 'required|string|max:30',
            'header_active_bg_color' => 'required|string|max:30',
            'header_active_text_color' => 'required|string|max:30',
            'header_login_bg_color' => 'required|string|max:30',
            'header_login_text_color' => 'required|string|max:30',
            'header_lang_bg_color' => 'nullable|string|max:30',
            'header_lang_text_color' => 'nullable|string|max:30',
            'header_shadow_color' => 'nullable|string|max:30',
            'header_is_sticky' => 'nullable',
            'mobile_panel_bg_color' => 'nullable|string|max:30',
            'mobile_panel_border_color' => 'nullable|string|max:30',
            'mobile_item_bg_color' => 'nullable|string|max:30',
            'mobile_item_text_color' => 'nullable|string|max:30',
            'mobile_active_bg_color' => 'nullable|string|max:30',
            'mobile_active_text_color' => 'nullable|string|max:30',
            'mobile_dropdown_bg_color' => 'nullable|string|max:30',
            'mobile_dropdown_text_color' => 'nullable|string|max:30',
            'mobile_hamburger_bg_color' => 'nullable|string|max:30',
            'mobile_hamburger_icon_color' => 'nullable|string|max:30',
            'topbar_bg_color' => 'required|string|max:30',
            'topbar_text_color' => 'required|string|max:30',
            'topbar_social_bg_color' => 'nullable|string|max:30',
            'topbar_social_text_color' => 'nullable|string|max:30',
            'accent_color' => 'nullable|string|max:30',
            'sections' => 'nullable|array',
            'footer_bg_color' => 'nullable|string|max:30',
            'footer_text_color' => 'nullable|string|max:30',
            'footer_heading_color' => 'nullable|string|max:30',
            'footer_border_top_color' => 'nullable|string|max:30',
            'footer_link_color' => 'nullable|string|max:30',
            'footer_link_hover_color' => 'nullable|string|max:30',
            'footer_social_bg_color' => 'nullable|string|max:30',
            'footer_social_text_color' => 'nullable|string|max:30',
            'footer_description' => 'nullable|string',
            'footer_copyright' => 'nullable|string|max:255',
        ]);

        $setting = ThemeSetting::current();

        // Kelola file logo header jika diunggah atau dihapus
        $logoPath = $setting->getRawOriginal('header_logo');
        if ($request->boolean('remove_header_logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = null;
        }

        if ($request->hasFile('header_logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('header_logo')->store('theme/logo', 'public');
        }

        // Olah urutan dan status aktif setiap section
        $sectionsInput = $request->input('sections', []);
        $defaults = ThemeSetting::defaultSections();
        $defaultKeys = array_column($defaults, null, 'key');

        $processedSections = [];
        $order = 1;

        if (is_array($sectionsInput)) {
            foreach ($sectionsInput as $key => $secData) {
                if (isset($defaultKeys[$key])) {
                    $def = $defaultKeys[$key];
                    $processedSections[] = [
                        'key' => $key,
                        'name' => $def['name'],
                        'desc' => $def['desc'],
                        'icon' => $def['icon'],
                        'is_active' => isset($secData['is_active']) && ($secData['is_active'] == '1' || $secData['is_active'] === true),
                        'order' => isset($secData['order']) ? (int) $secData['order'] : $order,
                    ];
                    $order++;
                }
            }
        }

        $existingKeys = array_column($processedSections, 'key');
        foreach ($defaults as $def) {
            if (!in_array($def['key'], $existingKeys)) {
                $processedSections[] = array_merge($def, ['order' => $order]);
                $order++;
            }
        }

        usort($processedSections, fn($a, $b) => $a['order'] <=> $b['order']);

        $updateData = [
            'header_logo' => $logoPath,
            'header_title' => !empty($validated['header_title']) ? $validated['header_title'] : 'PUSAT LAYANAN DISABILITAS',
            'header_subtitle' => !empty($validated['header_subtitle']) ? $validated['header_subtitle'] : 'UNIVERSITAS IBNU SINA',
            'header_bg_color' => $validated['header_bg_color'],
            'header_text_color' => $validated['header_text_color'],
            'header_active_bg_color' => $validated['header_active_bg_color'],
            'header_active_text_color' => $validated['header_active_text_color'],
            'header_login_bg_color' => $validated['header_login_bg_color'],
            'header_login_text_color' => $validated['header_login_text_color'],
            'header_lang_bg_color' => !empty($validated['header_lang_bg_color']) ? $validated['header_lang_bg_color'] : '#F2C14E',
            'header_lang_text_color' => !empty($validated['header_lang_text_color']) ? $validated['header_lang_text_color'] : '#173B65',
            'header_shadow_color' => !empty($validated['header_shadow_color']) ? $validated['header_shadow_color'] : $validated['header_bg_color'],
            'header_is_sticky' => $request->has('header_is_sticky'),
            'mobile_panel_bg_color' => !empty($validated['mobile_panel_bg_color']) ? $validated['mobile_panel_bg_color'] : '#0F2947',
            'mobile_panel_border_color' => !empty($validated['mobile_panel_border_color']) ? $validated['mobile_panel_border_color'] : '#2563A6',
            'mobile_item_bg_color' => !empty($validated['mobile_item_bg_color']) ? $validated['mobile_item_bg_color'] : '#173B65',
            'mobile_item_text_color' => !empty($validated['mobile_item_text_color']) ? $validated['mobile_item_text_color'] : '#ffffff',
            'mobile_active_bg_color' => !empty($validated['mobile_active_bg_color']) ? $validated['mobile_active_bg_color'] : '#2563A6',
            'mobile_active_text_color' => !empty($validated['mobile_active_text_color']) ? $validated['mobile_active_text_color'] : '#F2C14E',
            'mobile_dropdown_bg_color' => !empty($validated['mobile_dropdown_bg_color']) ? $validated['mobile_dropdown_bg_color'] : '#0B1F36',
            'mobile_dropdown_text_color' => !empty($validated['mobile_dropdown_text_color']) ? $validated['mobile_dropdown_text_color'] : '#EAF2FA',
            'mobile_hamburger_bg_color' => !empty($validated['mobile_hamburger_bg_color']) ? $validated['mobile_hamburger_bg_color'] : '#2563A6',
            'mobile_hamburger_icon_color' => !empty($validated['mobile_hamburger_icon_color']) ? $validated['mobile_hamburger_icon_color'] : '#ffffff',
            'topbar_bg_color' => $validated['topbar_bg_color'],
            'topbar_text_color' => $validated['topbar_text_color'],
            'topbar_social_bg_color' => !empty($validated['topbar_social_bg_color']) ? $validated['topbar_social_bg_color'] : '#2563A6',
            'topbar_social_text_color' => !empty($validated['topbar_social_text_color']) ? $validated['topbar_social_text_color'] : '#ffffff',
            'accent_color' => !empty($validated['accent_color']) ? $validated['accent_color'] : '#168C83',
            'sections_order' => $processedSections,
            'footer_bg_color' => !empty($validated['footer_bg_color']) ? $validated['footer_bg_color'] : '#173B65',
            'footer_text_color' => !empty($validated['footer_text_color']) ? $validated['footer_text_color'] : '#ffffff',
            'footer_heading_color' => !empty($validated['footer_heading_color']) ? $validated['footer_heading_color'] : '#F2C14E',
            'footer_border_top_color' => !empty($validated['footer_border_top_color']) ? $validated['footer_border_top_color'] : '#F2C14E',
            'footer_link_color' => !empty($validated['footer_link_color']) ? $validated['footer_link_color'] : '#ffffff',
            'footer_link_hover_color' => !empty($validated['footer_link_hover_color']) ? $validated['footer_link_hover_color'] : '#F2C14E',
            'footer_social_bg_color' => !empty($validated['footer_social_bg_color']) ? $validated['footer_social_bg_color'] : '#2563A6',
            'footer_social_text_color' => !empty($validated['footer_social_text_color']) ? $validated['footer_social_text_color'] : '#ffffff',
            'footer_description' => $validated['footer_description'] ?? $setting->footer_description,
            'footer_copyright' => $validated['footer_copyright'] ?? $setting->footer_copyright,
        ];

        $setting->update($updateData);

        try {
            Artisan::call('view:clear');
        } catch (\Throwable $e) {
        }

        Alert::success('Berhasil Disimpan', 'Warna header, footer, dan tata letak beranda berhasil diperbarui!');
        return redirect()->back();
    }

    /**
     * Kembalikan seluruh pengaturan ke default standar awal PLD UIS.
     */
    public function reset()
    {
        $setting = ThemeSetting::current();
        $logoPath = $setting->getRawOriginal('header_logo');
        if ($logoPath && Storage::disk('public')->exists($logoPath)) {
            Storage::disk('public')->delete($logoPath);
        }

        $setting->update(ThemeSetting::defaultAttributes());

        try {
            Artisan::call('view:clear');
        } catch (\Throwable $e) {
        }

        Alert::success('Berhasil Direset', 'Pengaturan tema header, footer, dan tata letak beranda berhasil dikembalikan ke standar awal.');
        return redirect()->back();
    }
}
