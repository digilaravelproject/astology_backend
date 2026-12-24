<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. E-E-A-T Authors & Reviewers
        Schema::create('seo_authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('role', 32)->default('writer'); // writer, reviewer, sme
            $table->string('credentials')->nullable();
            $table->json('bio_json')->nullable(); // per-language bio
            $table->string('photo')->nullable();
            $table->json('social_links_json')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 2. Master SEO Page Registry
        Schema::create('seo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 120)->unique();
            $table->string('page_type', 40)->index(); // hub, tool, calculator, panchang, horoscope, kundli, matchmaking, astrologer_category, resource, static, blog_hub, year_hub, nakshatra, zodiac
            $table->string('template_view', 120)->default('seo.templates.page');
            $table->string('service_handler', 120)->nullable(); // e.g. name-numerology, panchang, kundli
            $table->foreignId('parent_id')->nullable()->constrained('seo_pages')->nullOnDelete();
            $table->foreignId('default_language_id')->constrained('languages')->restrictOnDelete();
            $table->json('enabled_language_ids')->nullable();
            $table->string('priority', 4)->default('P1')->index(); // P0, P1, P2, P3
            $table->string('robots', 40)->default('index,follow');
            $table->boolean('is_in_sitemap')->default(true)->index();
            $table->decimal('sitemap_priority', 2, 1)->default(0.7);
            $table->string('sitemap_changefreq', 20)->default('weekly');
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('author_id')->nullable()->constrained('seo_authors')->nullOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('seo_authors')->nullOnDelete();
            $table->json('schema_types')->nullable();
            $table->unsignedInteger('cache_ttl_seconds')->default(3600);
            $table->json('config_json')->nullable(); // extra dynamic settings (city, sign, period, koota, house, etc.)
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Per-Language Editable Content & Slugs
        Schema::create('seo_page_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seo_page_id')->constrained('seo_pages')->cascadeOnDelete();
            $table->foreignId('language_id')->constrained('languages')->cascadeOnDelete();
            $table->string('slug', 160);
            $table->string('full_path', 255); // e.g. panchang/today, hi/panchang/aaj-ka-panchang
            $table->string('title', 200);
            $table->string('h1', 200)->nullable();
            $table->string('subtitle', 300)->nullable();
            $table->string('meta_title', 200)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_override', 255)->nullable();
            $table->text('intro_html')->nullable();
            $table->longText('body_html')->nullable();
            $table->json('faqs_json')->nullable();
            $table->json('howto_steps_json')->nullable();
            $table->json('custom_schema_json')->nullable();
            $table->string('status', 20)->default('published')->index(); // draft, published
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['seo_page_id', 'language_id']);
            $table->unique(['language_id', 'full_path']);
            $table->index('full_path');
        });

        // 4. Automatic 301 Redirects
        Schema::create('seo_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path', 255)->unique();
            $table->string('to_path', 255);
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->unsignedBigInteger('hits')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        // 5. Dynamic Navigation Menus
        Schema::create('seo_navigation_menus', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique(); // header, footer_horoscope, footer_free_services, etc.
            $table->string('location', 40)->index(); // header, footer, mobile_drawer, sidebar
            $table->string('name', 120);
            $table->json('label_json')->nullable(); // per-language menu group heading
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 6. Dynamic Navigation Items (Dropdowns & Mega-Menus)
        Schema::create('seo_navigation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('seo_navigation_menus')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('seo_navigation_items')->cascadeOnDelete();
            $table->foreignId('seo_page_id')->nullable()->constrained('seo_pages')->nullOnDelete();
            $table->string('external_url', 500)->nullable();
            $table->json('label_json'); // {"en": "Today Panchang", "hi": "आज का पंचांग", ...}
            $table->string('badge_text', 20)->nullable();
            $table->string('icon', 60)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('open_in_new_tab')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 7. Panchang Cities (25 Indian Pilot Cities + extensible)
        Schema::create('seo_panchang_cities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('state', 100)->nullable();
            $table->string('country', 60)->default('India');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('timezone', 60)->default('Asia/Kolkata');
            $table->boolean('is_pilot')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 8. Panchang DB L2 Cache
        Schema::create('seo_panchang_cache', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained('seo_panchang_cities')->cascadeOnDelete();
            $table->date('date');
            $table->string('language_code', 10)->default('en');
            $table->json('payload_json');
            $table->string('source', 40)->default('mock');
            $table->timestamp('fetched_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['city_id', 'date', 'language_code']);
        });

        // 9. Horoscope Entries (Daily/Tomorrow/Yesterday/Weekly/Monthly/Yearly/2027 + Life Areas)
        Schema::create('seo_horoscope_entries', function (Blueprint $table) {
            $table->id();
            $table->string('sign', 20)->index(); // aries..pisces
            $table->string('period', 20)->index(); // daily, tomorrow, yesterday, weekly, monthly, yearly
            $table->string('category', 20)->default('general')->index(); // general, love, career, finance, health
            $table->string('period_key', 20)->index(); // 2026-12-24, 2026-W52, 2026-12, 2027
            $table->foreignId('language_id')->constrained('languages')->cascadeOnDelete();
            $table->string('headline', 255)->nullable();
            $table->json('content_json'); // overview, love, career, finance, health, lucky_color, lucky_number, lucky_time
            $table->string('source', 30)->default('editorial'); // api, editorial, ai_reviewed, mock
            $table->boolean('is_published')->default(true)->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('seo_authors')->nullOnDelete();
            $table->timestamps();

            $table->unique(['sign', 'period', 'category', 'period_key', 'language_id'], 'seo_horoscope_unique_entry');
        });

        // 10. Astrologer SEO Taxonomies (Specialty, Language, City pages)
        Schema::create('seo_astrologer_taxonomies', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->index(); // specialty, language, city, intent
            $table->string('slug', 100)->unique();
            $table->string('name', 120);
            $table->json('filter_criteria_json')->nullable(); // maps to existing astrologers table filters
            $table->foreignId('seo_page_id')->nullable()->constrained('seo_pages')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 11. Global SEO Settings (Dynamic key-value)
        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('group', 40)->default('general')->index();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_settings');
        Schema::dropIfExists('seo_astrologer_taxonomies');
        Schema::dropIfExists('seo_horoscope_entries');
        Schema::dropIfExists('seo_panchang_cache');
        Schema::dropIfExists('seo_panchang_cities');
        Schema::dropIfExists('seo_navigation_items');
        Schema::dropIfExists('seo_navigation_menus');
        Schema::dropIfExists('seo_redirects');
        Schema::dropIfExists('seo_page_translations');
        Schema::dropIfExists('seo_pages');
        Schema::dropIfExists('seo_authors');
    }
};
