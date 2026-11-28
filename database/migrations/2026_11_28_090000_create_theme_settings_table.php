<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('theme_settings')) {
            Schema::create('theme_settings', function (Blueprint $table) {
                $table->id();

                // Header / Navbar Styling (PA – Professional Accessibility)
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

                // Mobile & Tablet Menu Styling (< 1200px)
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

                // Topbar Styling
                $table->string('topbar_bg_color', 30)->default('#0F2947');
                $table->string('topbar_text_color', 30)->default('#ffffff');
                $table->string('topbar_social_bg_color', 30)->nullable()->default('#2563A6');
                $table->string('topbar_social_text_color', 30)->nullable()->default('#ffffff');

                // Website Accent Color
                $table->string('accent_color', 30)->default('#168C83');

                // Reordering Sections JSON
                $table->json('sections_order')->nullable();

                // Footer Styling & Content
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_settings');
    }
};
