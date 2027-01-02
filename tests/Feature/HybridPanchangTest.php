<?php

namespace Tests\Feature;

use App\Models\SeoPanchangCache;
use App\Models\SeoPanchangCity;
use App\Models\SeoSetting;
use App\Services\AstrologyEngine\AstrologyEngineManager;
use App\Services\AstrologyEngine\Drivers\AstrologyApiEngine;
use App\Services\Calculators\LocalPanchangCalculator;
use App\Services\Seo\PanchangCacheService;
use Carbon\CarbonImmutable;
use Database\Seeders\SeoMasterSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HybridPanchangTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('languages')) {
            Schema::create('languages', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('blogs')) {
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
        if (! Schema::hasTable('cache')) {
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
        Cache::store(config('seo.cache_store', 'seo_failover'))->clear();
    }

    public function test_local_panchang_calculator_returns_complete_vedic_data(): void
    {
        $calc = new LocalPanchangCalculator();
        $res = $calc->calculate(19.0760, 72.8777, 'Asia/Kolkata', '2026-04-15', 'en');

        $this->assertTrue($res['success']);
        $this->assertFalse($res['is_mock']);
        $this->assertSame('local_ephemeris', $res['source']);

        $d = $res['data'];
        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $d['sunrise']);
        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $d['sunset']);
        $this->assertNotEmpty($d['tithi']['name']);
        $this->assertNotEmpty($d['nakshatra']['name']);
        $this->assertNotEmpty($d['yoga']['name']);
        $this->assertNotEmpty($d['karana']['name']);
        $this->assertNotEmpty($d['rahu_kaal']['start']);
        $this->assertNotEmpty($d['abhijit_muhurat']['start']);
        $this->assertCount(8, $d['choghadiya']['day']);
        $this->assertCount(8, $d['choghadiya']['night']);
        $this->assertCount(12, $d['hora']['day']);
        $this->assertCount(12, $d['hora']['night']);
        $this->assertCount(8, $d['gowri_panchangam']['day']);
        $this->assertCount(8, $d['gowri_panchangam']['night']);
    }

    public function test_seo_setting_encrypts_and_masks_astrologyapi_secrets(): void
    {
        SeoSetting::setValue('astrologyapi_api_key', 'super-secret-key-9876', 'astrologyapi');

        $rawDb = SeoSetting::where('key', 'astrologyapi_api_key')->value('value');
        $this->assertNotSame('super-secret-key-9876', $rawDb);
        $this->assertSame('super-secret-key-9876', SeoSetting::getDecryptedValue('astrologyapi_api_key'));
        $this->assertSame('••••••••9876', SeoSetting::maskSecret(SeoSetting::getDecryptedValue('astrologyapi_api_key')));
    }

    public function test_astrologyapi_engine_uses_db_creds_and_enriches_hybrid_data(): void
    {
        SeoSetting::setValue('astrology_engine_driver', 'astrologyapi', 'engine');
        SeoSetting::setValue('astrologyapi_user_id', '123456', 'astrologyapi');
        SeoSetting::setValue('astrologyapi_api_key', 'test-api-key-1234', 'astrologyapi');

        Http::fake([
            'https://json.astrologyapi.com/v1/advanced_panchang' => Http::response([
                'day' => 'Wednesday',
                'sunrise' => '06:21:10',
                'sunset' => '18:54:02',
                'paksha' => 'Shukla Paksha',
                'tithi' => ['details' => ['tithi_name' => 'Tritiya', 'tithi_number' => 3], 'end_time' => ['hour' => 14, 'minute' => 30]],
                'nakshatra' => ['details' => ['nak_name' => 'Rohini', 'ruler' => 'Moon'], 'end_time' => ['hour' => 16, 'minute' => 45]],
                'yog' => ['details' => ['yog_name' => 'Siddhi'], 'end_time' => ['hour' => 19, 'minute' => 10]],
                'karan' => ['details' => ['karan_name' => 'Taitila'], 'end_time' => ['hour' => 14, 'minute' => 30]],
            ], 200),
        ]);

        $manager = app(AstrologyEngineManager::class);
        $this->assertSame('astrologyapi', $manager->resolveDriverName());

        $engine = new AstrologyApiEngine();
        $res = $engine->getPanchang(19.0760, 72.8777, 'Asia/Kolkata', '2026-04-15', 'en');

        $this->assertTrue($res['success']);
        $this->assertSame('astrologyapi', $res['source']);
        $this->assertSame('Tritiya', $res['data']['tithi']['name']);
        $this->assertSame('06:21', $res['data']['sunrise']);
        $this->assertCount(8, $res['data']['choghadiya']['day']);
        $this->assertCount(12, $res['data']['hora']['day']);
    }

    public function test_astrologyapi_engine_parses_12h_pm_times_and_string_windows(): void
    {
        SeoSetting::setValue('astrology_engine_driver', 'astrologyapi', 'engine');
        SeoSetting::setValue('astrologyapi_user_id', '123456', 'astrologyapi');
        SeoSetting::setValue('astrologyapi_api_key', 'test-api-key-1234', 'astrologyapi');

        Http::fake([
            'https://json.astrologyapi.com/v1/advanced_panchang' => Http::response([
                'day' => 'Wednesday',
                'sunrise' => '6:21 AM',
                'sunset' => '6:54 PM',
                'moonrise' => '12:15 AM',
                'moonset' => '12:30 PM',
                'rahukaal' => '12:30 PM - 02:00 PM',
                'guliKaal' => '11:00 AM to 12:30 PM',
            ], 200),
        ]);

        $engine = new AstrologyApiEngine();
        $res = $engine->getPanchang(19.0760, 72.8777, 'Asia/Kolkata', '2026-04-15', 'en');

        $this->assertTrue($res['success']);
        $this->assertSame('06:21', $res['data']['sunrise']);
        $this->assertSame('18:54', $res['data']['sunset']);
        $this->assertSame('00:15', $res['data']['moonrise']);
        $this->assertSame('12:30', $res['data']['moonset']);
        $this->assertSame(['start' => '12:30', 'end' => '14:00'], $res['data']['rahu_kaal']);
        $this->assertSame(['start' => '11:00', 'end' => '12:30'], $res['data']['gulika_kaal']);
    }

    public function test_hybrid_cache_uses_short_ttl_on_api_fallback_and_long_ttl_for_past_dates(): void
    {
        $city = SeoPanchangCity::where('slug', 'mumbai')->firstOrFail();

        // 1. Live failure -> local fallback with short 15-minute TTL
        SeoSetting::setValue('astrology_engine_driver', 'astrologyapi', 'engine');
        SeoSetting::setValue('astrologyapi_user_id', '123456', 'astrologyapi');
        SeoSetting::setValue('astrologyapi_api_key', 'test-api-key-1234', 'astrologyapi');

        Http::fake([
            'https://json.astrologyapi.com/*' => Http::response(['error' => 'Temporary outage'], 500),
        ]);

        $today = CarbonImmutable::now('Asia/Kolkata')->toDateString();
        $service = app(PanchangCacheService::class);
        $fallbackRes = $service->getForCityAndDate($city, $today, 'en', true);

        $this->assertTrue($fallbackRes['success']);
        $this->assertTrue($fallbackRes['is_fallback']);
        $this->assertSame('local_ephemeris', $fallbackRes['source']);

        $row = SeoPanchangCache::where('city_id', $city->id)->whereDate('date', $today)->firstOrFail();
        $diffMinutes = now()->diffInMinutes($row->expires_at);
        $this->assertLessThanOrEqual(20, $diffMinutes);

        // 2. Past date with local ephemeris only -> long 30-day TTL
        SeoSetting::setValue('astrology_engine_driver', 'null', 'engine');
        $pastDate = CarbonImmutable::now('Asia/Kolkata')->subDays(5)->toDateString();
        $pastRes = $service->getForCityAndDate($city, $pastDate, 'en', true);

        $this->assertTrue($pastRes['success']);
        $this->assertFalse($pastRes['is_fallback']);

        $pastRow = SeoPanchangCache::where('city_id', $city->id)->whereDate('date', $pastDate)->firstOrFail();
        $this->assertGreaterThanOrEqual(25, now()->diffInDays($pastRow->expires_at));
    }

    public function test_public_panchang_api_endpoints_work_without_exposing_keys(): void
    {
        $this->getJson('/api/v1/panchang/cities')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson('/api/v1/panchang/today?city=mumbai')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['success', 'source', 'date', 'city', 'data' => ['tithi', 'nakshatra', 'yoga', 'karana', 'rahu_kaal', 'choghadiya', 'hora']]);

        $this->getJson('/api/v1/panchang/tomorrow?city=delhi')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson('/api/v1/panchang/rahu-kaal?city=mumbai')
            ->assertOk()
            ->assertJsonStructure(['success', 'data' => ['rahu_kaal', 'gulika_kaal', 'yamaganda_kaal', 'abhijit_muhurat']]);

        $this->getJson('/api/v1/panchang/choghadiya?city=mumbai')
            ->assertOk()
            ->assertJsonCount(8, 'data.choghadiya.day')
            ->assertJsonCount(8, 'data.choghadiya.night');

        $this->getJson('/api/v1/panchang/hora?city=mumbai')
            ->assertOk()
            ->assertJsonCount(12, 'data.hora.day')
            ->assertJsonCount(12, 'data.hora.night');

        // GPS coordinate support
        $this->getJson('/api/v1/panchang?lat=28.61&lng=77.20&date=2026-04-15')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('date', '2026-04-15');

        // Validation rejects malformed date
        $this->getJson('/api/v1/panchang?date=not-a-date')
            ->assertStatus(422);
    }

    public function test_all_panchang_web_pages_and_redirects_render(): void
    {
        $this->get('/panchang/tomorrow-panchang')
            ->assertStatus(301)
            ->assertRedirect('/panchang/tomorrow');

        foreach (['today', 'tomorrow', 'rahu-kaal', 'choghadiya', 'hora', 'karana', 'vaar', 'tithi', 'yoga'] as $slug) {
            $this->get("/panchang/{$slug}")->assertOk();
        }

        $this->get('/panchang/choghadiya')->assertSee('Day Choghadiya', false);
        $this->get('/panchang/hora')->assertSee('Day Hora', false);
        $this->get('/panchang/rahu-kaal')->assertSee('Avoid New Work', false);
    }
}
