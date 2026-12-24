<?php

namespace Tests\Feature;

use App\Models\Language;
use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use App\Models\SeoPanchangCity;
use App\Models\SeoRedirect;
use App\Services\AstrologyEngine\AstrologyEngineManager;
use App\Services\AstrologyEngine\Drivers\ProkeralaEngine;
use App\Services\Calculators\CalculatorRegistry;
use Database\Seeders\SeoMasterSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SeoCmsSystemTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Create minimal existing prerequisite tables in SQLite :memory: without touching legacy MySQL migrations
        if (!Schema::hasTable('languages')) {
            Schema::create('languages', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->text('content')->nullable();
                $table->string('author')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('cache')) {
            Schema::create('cache', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->mediumText('value');
                $table->integer('expiration');
            });
        }

        $migration = require base_path('database/migrations/2026_12_24_000001_create_seo_cms_tables.php');
        $migration->down();
        $migration->up();

        $this->seed(SeoMasterSeeder::class);
    }

    public function test_seeder_populates_all_required_seo_entities(): void
    {
        $this->assertEquals(4, Language::whereIn('code', ['en', 'hi', 'mr', 'kn'])->count());
        $this->assertEquals(25, SeoPanchangCity::count());
        $this->assertGreaterThan(140, SeoPage::count());
        $this->assertTrue(SeoPage::where('page_key', 'panchang.today')->exists());
        $this->assertTrue(SeoPage::where('page_key', 'year.2027')->exists());
        $this->assertTrue(SeoPage::where('page_key', 'matchmaking.koota.nadi')->exists());
        $this->assertTrue(SeoPage::where('page_key', 'astrologer.kp-astrology')->exists());
        $this->assertTrue(SeoPage::where('page_key', 'nakshatra.ashwini')->exists());
        $this->assertTrue(SeoPage::where('page_key', 'kundli.house.tenth')->exists());
    }

    public function test_sitemap_index_and_group_xml_return_200(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<sitemapindex', false)
            ->assertSee('/sitemaps/panchang.xml', false);

        $this->get('/sitemaps/panchang.xml')
            ->assertOk()
            ->assertSee('/panchang/today/mumbai', false);
    }

    public function test_public_panchang_horoscope_and_calculator_pages_render(): void
    {
        $this->get('/panchang/today')
            ->assertOk()
            ->assertSee('Today Panchang', false)
            ->assertSee('application/ld+json', false);

        $this->get('/panchang/today/mumbai')
            ->assertOk()
            ->assertSee('Mumbai', false);

        $this->get('/horoscope/daily-horoscope')
            ->assertOk()
            ->assertSee('Aries', false);

        $this->get('/horoscope/daily-horoscope/aries')
            ->assertOk()
            ->assertSee('Aries', false)
            ->assertDontSee('{date}', false);

        $this->get('/horoscope/tomorrow-horoscope')
            ->assertOk()
            ->assertDontSee('{date}', false);

        $this->get('/numerology/name-numerology-calculator')
            ->assertOk()
            ->assertSee('Calculate Now', false);

        $this->post('/numerology/name-numerology-calculator', [
            'name' => 'Rahul Sharma',
            'system' => 'chaldean',
        ])->assertOk()->assertSee('Your Result', false);
    }

    public function test_slug_edit_auto_creates_301_redirect(): void
    {
        $page = SeoPage::where('page_key', 'calc.age')->firstOrFail();
        $enLang = Language::where('code', 'en')->firstOrFail();
        $tr = SeoPageTranslation::where('seo_page_id', $page->id)
            ->where('language_id', $enLang->id)
            ->firstOrFail();

        $oldPath = $tr->full_path;
        $tr->update(['full_path' => 'tools/exact-age-calculator', 'slug' => 'exact-age-calculator']);

        $this->assertTrue(SeoRedirect::where('from_path', $oldPath)->where('to_path', '/tools/exact-age-calculator')->exists());
        $this->get('/' . $oldPath)->assertStatus(301)->assertRedirect('/tools/exact-age-calculator');
    }

    public function test_multilingual_fallback_uses_source_canonical_and_noindex(): void
    {
        // Age calculator only has EN translation seeded; requesting /mr/age-calculator should fallback safely
        $response = $this->get('/mr/age-calculator');
        $response->assertOk();
        $response->assertSee('noindex,follow', false);
        $response->assertSee('age-calculator', false);
    }

    public function test_duplicate_policy_routes_301_redirect(): void
    {
        $this->get('/page/about-us')->assertStatus(301)->assertRedirect('/about-us');
        $this->get('/page/privacy-policy')->assertStatus(301)->assertRedirect('/privacy-policy');
    }

    public function test_admin_seo_routes_require_authentication(): void
    {
        $this->get('/admin/seo')->assertRedirect(route('admin.login'));
        $this->get('/admin/seo/menus')->assertRedirect(route('admin.login'));
        $this->get('/admin/seo/redirects')->assertRedirect(route('admin.login'));
        $this->get('/admin/seo/settings')->assertRedirect(route('admin.login'));
    }

    public function test_zero_api_calculators_produce_valid_results(): void
    {
        $registry = app(CalculatorRegistry::class);

        $nameResult = $registry->dispatch('name-numerology', ['name' => 'Aarav', 'system' => 'chaldean']);
        $this->assertTrue($nameResult['success'] ?? false);

        $lifePath = $registry->dispatch('life-path', ['dob' => '1995-08-15']);
        $this->assertTrue($lifePath['success'] ?? false);

        $loShu = $registry->dispatch('lo-shu-grid', ['dob' => '1995-08-15']);
        $this->assertTrue($loShu['success'] ?? false);

        $flames = $registry->dispatch('flames', ['name1' => 'Aarav', 'name2' => 'Diya']);
        $this->assertTrue($flames['success'] ?? false);

        $age = $registry->dispatch('age', ['dob' => '1995-08-15']);
        $this->assertTrue($age['success'] ?? false);
    }

    public function test_astrology_engine_mock_and_prokerala_safe_failure(): void
    {
        $mock = app(AstrologyEngineManager::class)->driver('null');
        $panchang = $mock->getPanchang(19.0760, 72.8777, 'Asia/Kolkata', '2026-12-24');
        $this->assertTrue($panchang['success']);
        $this->assertTrue($panchang['is_mock']);

        $prokerala = new ProkeralaEngine();
        $fail = $prokerala->getPanchang(19.0760, 72.8777, 'Asia/Kolkata', '2026-12-24');
        $this->assertFalse($fail['success']);

        $divine = new \App\Services\AstrologyEngine\Drivers\DivineApiEngine();
        $divineFail = $divine->getPanchang(19.0760, 72.8777, 'Asia/Kolkata', '2026-12-24');
        $this->assertFalse($divineFail['success']);
        $this->assertSame('divineapi', $divineFail['source']);

        $pclick = new \App\Services\AstrologyEngine\Drivers\PanchangClickEngine();
        $pclickFail = $pclick->getPanchang(19.0760, 72.8777, 'Asia/Kolkata', '2026-12-24');
        $this->assertFalse($pclickFail['success']);
        $this->assertSame('panchangclick', $pclickFail['source']);

        // Manager safely falls back to null mock when credentials are missing
        $this->assertSame('null', app(AstrologyEngineManager::class)->resolveDriverName('divineapi'));
        $this->assertSame('null', app(AstrologyEngineManager::class)->resolveDriverName('panchangclick'));
    }

    public function test_homepage_renders_safely_with_internal_links_and_no_guarantee_claims(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('/panchang/today', false);
        $response->assertSee('/kundli', false);
        $response->assertSee('/numerology/name-numerology-calculator', false);
        $response->assertSee('/horoscope/daily-horoscope', false);
        $response->assertDontSee('100% Accurate Predictions', false);
        $response->assertDontSee('100% accurate Vedic predictions', false);
        $response->assertDontSee('22 May 2025', false);
        $response->assertDontSee('27 Jul 2026', false);
    }

    public function test_new_admin_seo_crud_routes_require_auth(): void
    {
        $this->post('/admin/seo/cities', [])->assertRedirect(route('admin.login'));
        $this->post('/admin/seo/horoscopes', [])->assertRedirect(route('admin.login'));
        $this->post('/admin/seo/authors', [])->assertRedirect(route('admin.login'));
    }

    public function test_astrologer_directory_and_category_pages_render(): void
    {
        foreach (['/chat-with-astrologer', '/talk-to-astrologer'] as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee('Why Surya Path?', false);
            $response->assertSee('How we verify astrologers', false);
            $response->assertSee('Filter &amp; Sort Astrologers', false);
            $response->assertSee('About Surya Path', false);
        }

        foreach (['/free-astrology-chat', '/online-astrology', '/astrologer/love-astrologer', '/astrologer/numerology'] as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee('Filter &amp; Sort Astrologers', false);
            $response->assertDontSee('Why Surya Path?', false);
            $response->assertDontSee('About Surya Path', false);
            $response->assertDontSee('Confused about love, career, or life?', false);
        }
    }

    public function test_horoscope_auto_rolls_across_yesterday_today_tomorrow(): void
    {
        $en = \App\Models\Language::where('code', 'en')->firstOrFail();
        $today = now('Asia/Kolkata')->toDateString();
        $tomorrow = now('Asia/Kolkata')->addDay()->toDateString();

        \App\Models\SeoHoroscopeEntry::create([
            'sign' => 'aries',
            'period' => 'daily',
            'category' => 'general',
            'period_key' => $tomorrow,
            'language_id' => $en->id,
            'headline' => 'Tomorrow Special Aries',
            'content_json' => ['overview' => 'Unique tomorrow rolling overview'],
            'source' => 'editorial',
            'is_published' => true,
        ]);

        // On today, tomorrow tab picks up the entry saved for tomorrow under period=daily
        $service = app(\App\Services\Seo\HoroscopeService::class);
        $tomRes = $service->getEntry('aries', 'tomorrow', 'general', 'en');
        $this->assertFalse($tomRes['is_mock']);
        $this->assertSame('Unique tomorrow rolling overview', $tomRes['content']['overview']);

        // Next day: exact same row saved for $tomorrow becomes 'today'
        $nextDayAsToday = $service->getEntry('aries', 'daily', 'general', 'en', $tomorrow);
        $this->assertSame('Unique tomorrow rolling overview', $nextDayAsToday['content']['overview']);

        // Also check H1 on /horoscope/daily-horoscope shows "Today's"
        $this->get('/horoscope/daily-horoscope')
            ->assertOk()
            ->assertSee("Today's", false);

        // And $today remains clean mock/separate
        $todayRes = $service->getEntry('aries', 'daily', 'general', 'en', $today);
        $this->assertSame($today, $todayRes['period_key']);
    }
}
