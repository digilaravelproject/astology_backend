<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\SeoAuthor;
use App\Models\SeoHoroscopeEntry;
use App\Models\SeoNavigationItem;
use App\Models\SeoNavigationMenu;
use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use App\Models\SeoPanchangCity;
use App\Models\SeoRedirect;
use App\Models\SeoSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SeoManagerController extends Controller
{
    public function index(Request $request)
    {
        $query = SeoPage::with(['translations.language', 'defaultLanguage', 'parent'])
            ->when($request->filled('type'), fn ($q) => $q->where('page_type', $request->string('type')))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->string('priority')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->string('search') . '%';
                $q->where('page_key', 'like', $term)
                  ->orWhereHas('translations', fn ($tq) => $tq->where('title', 'like', $term)->orWhere('full_path', 'like', $term));
            })
            ->orderBy('priority')
            ->orderBy('sort_order');

        $pages = $query->paginate(25)->withQueryString();
        $stats = [
            'total_pages' => SeoPage::count(),
            'active_pages' => SeoPage::where('is_active', true)->count(),
            'redirects' => SeoRedirect::where('is_active', true)->count(),
            'cities' => SeoPanchangCity::where('is_active', true)->count(),
            'menus' => SeoNavigationMenu::count(),
            'languages' => Language::where('is_active', true)->count(),
        ];

        return view('admin.seo.index', compact('pages', 'stats'));
    }

    public function create()
    {
        $languages = Language::where('is_active', true)->orderBy('id')->get();
        $parents = SeoPage::with('translations')->orderBy('page_key')->get();
        $authors = SeoAuthor::where('is_active', true)->orderBy('name')->get();
        return view('admin.seo.form', ['page' => new SeoPage(), 'languages' => $languages, 'parents' => $parents, 'authors' => $authors]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'page_key' => 'required|string|max:120|unique:seo_pages,page_key',
            'page_type' => 'required|string|max:40',
            'template_view' => 'required|string|max:120',
            'service_handler' => 'nullable|string|max:120',
            'parent_id' => 'nullable|exists:seo_pages,id',
            'default_language_id' => 'required|exists:languages,id',
            'enabled_language_ids' => 'nullable|array',
            'priority' => 'required|in:P0,P1,P2,P3',
            'robots' => 'required|string|max:40',
            'is_in_sitemap' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'author_id' => 'nullable|exists:seo_authors,id',
            'reviewer_id' => 'nullable|exists:seo_authors,id',
            'translations' => 'required|array',
        ]);

        $page = SeoPage::create([
            'page_key' => Str::slug($data['page_key'], '.'),
            'page_type' => $data['page_type'],
            'template_view' => $data['template_view'],
            'service_handler' => $data['service_handler'] ?? null,
            'parent_id' => $data['parent_id'] ?? null,
            'default_language_id' => $data['default_language_id'],
            'enabled_language_ids' => array_map('intval', $data['enabled_language_ids'] ?? [$data['default_language_id']]),
            'priority' => $data['priority'],
            'robots' => $data['robots'],
            'is_in_sitemap' => $request->boolean('is_in_sitemap', true),
            'sitemap_priority' => (float) ($request->input('sitemap_priority', 0.7)),
            'sitemap_changefreq' => (string) ($request->input('sitemap_changefreq', 'weekly')),
            'is_active' => $request->boolean('is_active', true),
            'author_id' => $data['author_id'] ?? null,
            'reviewer_id' => $data['reviewer_id'] ?? null,
            'schema_types' => $request->input('schema_types', ['Organization', 'BreadcrumbList']),
        ]);

        $this->saveTranslations($page, $request->input('translations', []));
        $this->clearSeoCaches();

        return redirect()->route('admin.seo.pages.edit', $page->id)->with('success', 'SEO page created successfully.');
    }

    public function edit(SeoPage $page)
    {
        $page->load('translations');
        $languages = Language::where('is_active', true)->orderBy('id')->get();
        $parents = SeoPage::with('translations')->where('id', '!=', $page->id)->orderBy('page_key')->get();
        $authors = SeoAuthor::where('is_active', true)->orderBy('name')->get();
        return view('admin.seo.form', compact('page', 'languages', 'parents', 'authors'));
    }

    public function update(Request $request, SeoPage $page)
    {
        $data = $request->validate([
            'page_type' => 'required|string|max:40',
            'template_view' => 'required|string|max:120',
            'service_handler' => 'nullable|string|max:120',
            'parent_id' => 'nullable|exists:seo_pages,id',
            'default_language_id' => 'required|exists:languages,id',
            'enabled_language_ids' => 'nullable|array',
            'priority' => 'required|in:P0,P1,P2,P3',
            'robots' => 'required|string|max:40',
            'is_in_sitemap' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'author_id' => 'nullable|exists:seo_authors,id',
            'reviewer_id' => 'nullable|exists:seo_authors,id',
            'translations' => 'nullable|array',
        ]);

        $page->update([
            'page_type' => $data['page_type'],
            'template_view' => $data['template_view'],
            'service_handler' => $data['service_handler'] ?? null,
            'parent_id' => $data['parent_id'] ?? null,
            'default_language_id' => $data['default_language_id'],
            'enabled_language_ids' => array_map('intval', $data['enabled_language_ids'] ?? [$data['default_language_id']]),
            'priority' => $data['priority'],
            'robots' => $data['robots'],
            'is_in_sitemap' => $request->boolean('is_in_sitemap'),
            'sitemap_priority' => (float) ($request->input('sitemap_priority', $page->sitemap_priority ?? 0.7)),
            'sitemap_changefreq' => (string) ($request->input('sitemap_changefreq', $page->sitemap_changefreq ?? 'weekly')),
            'is_active' => $request->boolean('is_active'),
            'author_id' => $data['author_id'] ?? null,
            'reviewer_id' => $data['reviewer_id'] ?? null,
            'schema_types' => $request->input('schema_types', ['Organization', 'BreadcrumbList']),
        ]);

        $this->saveTranslations($page, $request->input('translations', []));
        $this->clearSeoCaches();

        return redirect()->route('admin.seo.pages.edit', $page->id)->with('success', 'SEO page updated. Old slugs automatically received 301 redirects.');
    }

    public function destroy(SeoPage $page)
    {
        $page->delete();
        $this->clearSeoCaches();
        return redirect()->route('admin.seo.pages.index')->with('success', 'SEO page deleted.');
    }

    public function menus()
    {
        $menus = SeoNavigationMenu::with(['items.page.translations', 'items.parent'])->orderBy('location')->orderBy('sort_order')->get();
        $pages = SeoPage::with('translations')->where('is_active', true)->orderBy('page_key')->get();
        return view('admin.seo.menus', compact('menus', 'pages'));
    }

    public function storeMenuItem(Request $request)
    {
        $data = $request->validate([
            'menu_id' => 'required|exists:seo_navigation_menus,id',
            'parent_id' => 'nullable|exists:seo_navigation_items,id',
            'seo_page_id' => 'nullable|exists:seo_pages,id',
            'external_url' => 'nullable|url|max:500',
            'label_en' => 'required|string|max:120',
            'label_hi' => 'nullable|string|max:120',
            'label_mr' => 'nullable|string|max:120',
            'label_kn' => 'nullable|string|max:120',
            'badge_text' => 'nullable|string|max:20',
            'sort_order' => 'nullable|integer|min:0',
            'open_in_new_tab' => 'nullable|boolean',
        ]);

        $labels = array_filter([
            'en' => $data['label_en'],
            'hi' => $data['label_hi'] ?? null,
            'mr' => $data['label_mr'] ?? null,
            'kn' => $data['label_kn'] ?? null,
        ]);

        SeoNavigationItem::create([
            'menu_id' => $data['menu_id'],
            'parent_id' => $data['parent_id'] ?? null,
            'seo_page_id' => $data['seo_page_id'] ?? null,
            'external_url' => $data['external_url'] ?? null,
            'label_json' => $labels,
            'badge_text' => $data['badge_text'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'is_active' => true,
        ]);

        $this->clearSeoCaches();
        return back()->with('success', 'Navigation item added.');
    }

    public function destroyMenuItem(SeoNavigationItem $item)
    {
        $item->delete();
        $this->clearSeoCaches();
        return back()->with('success', 'Navigation item removed.');
    }

    public function redirects()
    {
        $redirects = SeoRedirect::latest()->paginate(30);
        return view('admin.seo.redirects', compact('redirects'));
    }

    public function storeRedirect(Request $request)
    {
        $data = $request->validate([
            'from_path' => 'required|string|max:255',
            'to_path' => 'required|string|max:255',
            'status_code' => 'required|in:301,302,410',
        ]);

        $from = trim(strtolower($data['from_path']), '/');
        SeoRedirect::updateOrCreate(
            ['from_path' => $from],
            [
                'to_path' => str_starts_with($data['to_path'], 'http') ? $data['to_path'] : '/' . ltrim($data['to_path'], '/'),
                'status_code' => (int) $data['status_code'],
                'is_active' => true,
                'created_by' => auth('admin')->id(),
            ]
        );

        return back()->with('success', 'Redirect saved.');
    }

    public function destroyRedirect(SeoRedirect $redirect)
    {
        $redirect->delete();
        return back()->with('success', 'Redirect deleted.');
    }

    public function settings()
    {
        $engineKeys = [
            'astrology_engine_driver' => [
                'group' => 'engine',
                'default' => (string) config('seo.engine.driver', 'null'),
                'description' => 'Active astrology provider. Select AstrologyAPI for live hybrid mode (falls back automatically to local ephemeris if unreachable).',
            ],
            'astrologyapi_user_id' => [
                'group' => 'astrologyapi',
                'default' => '',
                'description' => 'AstrologyAPI User ID (stored server-side only, never exposed to app).',
            ],
            'astrologyapi_api_key' => [
                'group' => 'astrologyapi',
                'default' => '',
                'description' => 'AstrologyAPI Key (encrypted at rest; leave blank to keep existing key).',
            ],
            'astrologyapi_base_url' => [
                'group' => 'astrologyapi',
                'default' => 'https://json.astrologyapi.com',
                'description' => 'AstrologyAPI base URL (default: https://json.astrologyapi.com).',
            ],
            'astrologyapi_access_token' => [
                'group' => 'astrologyapi',
                'default' => '',
                'description' => 'Optional AstrologyAPI Access Token (x-astrologyapi-key header; encrypted at rest).',
            ],
        ];

        $existingSettings = SeoSetting::orderBy('group')->orderBy('key')->get();
        $byKey = $existingSettings->keyBy('key');

        $engineSettings = [];
        foreach ($engineKeys as $k => $meta) {
            $row = $byKey->get($k);
            $rawValue = $row ? $row->value : $meta['default'];
            $isSecret = SeoSetting::isSecretKey($k);
            $hasSaved = false;
            $displayValue = $rawValue;

            if ($isSecret) {
                $decrypted = SeoSetting::getDecryptedValue($k);
                $hasSaved = is_string($decrypted) && $decrypted !== '';
                $displayValue = $hasSaved ? SeoSetting::maskSecret($decrypted) : '';
            }

            $engineSettings[$k] = [
                'key' => $k,
                'group' => $meta['group'],
                'value' => $displayValue,
                'is_secret' => $isSecret,
                'has_saved' => $hasSaved,
                'description' => $row?->description ?: $meta['description'],
            ];
        }

        $settings = $existingSettings->reject(fn ($s) => array_key_exists($s->key, $engineKeys))->values();
        $engineManager = app(\App\Services\AstrologyEngine\AstrologyEngineManager::class);
        $engineStatus = [
            'selected_driver' => (string) ($engineSettings['astrology_engine_driver']['value'] ?: 'null'),
            'resolved_driver' => $engineManager->resolveDriverName(),
            'astrologyapi_ready' => $engineManager->hasCredentials('astrologyapi'),
        ];

        $cities = SeoPanchangCity::orderBy('sort_order')->get();
        $authors = SeoAuthor::orderBy('name')->get();
        $horoscopes = SeoHoroscopeEntry::with('language')->latest()->take(30)->get();
        $languages = Language::where('is_active', true)->orderBy('id')->get();
        return view('admin.seo.settings', compact('settings', 'engineSettings', 'engineStatus', 'cities', 'authors', 'horoscopes', 'languages'));
    }

    public function storeCity(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'timezone' => 'required|string|max:60',
        ]);

        SeoPanchangCity::updateOrCreate(
            ['slug' => Str::slug($data['slug'])],
            [
                'name' => $data['name'],
                'state' => $data['state'] ?? null,
                'country' => 'India',
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'timezone' => $data['timezone'],
                'is_pilot' => $request->boolean('is_pilot'),
                'is_active' => true,
            ]
        );
        $this->clearSeoCaches();
        return back()->with('success', 'Panchang city saved.');
    }

    public function storeHoroscope(Request $request)
    {
        $data = $request->validate([
            'sign' => 'required|in:aries,taurus,gemini,cancer,leo,virgo,libra,scorpio,sagittarius,capricorn,aquarius,pisces',
            'period' => 'required|in:daily,tomorrow,yesterday,weekly,monthly,yearly',
            'category' => 'required|in:general,love,career,finance,health',
            'period_key' => 'required|string|max:20',
            'language_id' => 'required|exists:languages,id',
            'headline' => 'nullable|string|max:255',
            'overview' => 'required|string',
            'love' => 'nullable|string',
            'career' => 'nullable|string',
            'finance' => 'nullable|string',
            'health' => 'nullable|string',
            'mood' => 'nullable|string|max:60',
            'lucky_number' => 'nullable|string|max:20',
            'lucky_color' => 'nullable|string|max:40',
        ]);

        // Rolling daily entries are always stored canonically by calendar date (YYYY-MM-DD)
        // under period='daily' so tomorrow automatically becomes today and today becomes yesterday.
        $canonicalPeriod = in_array($data['period'], ['daily', 'tomorrow', 'yesterday'], true)
            ? 'daily'
            : $data['period'];

        $content = array_filter([
            'overview' => $data['overview'],
            'love' => $data['love'] ?? null,
            'career' => $data['career'] ?? null,
            'finance' => $data['finance'] ?? null,
            'health' => $data['health'] ?? null,
            'mood' => $data['mood'] ?? null,
            'lucky_number' => $data['lucky_number'] ?? null,
            'lucky_color' => $data['lucky_color'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        SeoHoroscopeEntry::updateOrCreate(
            [
                'sign' => $data['sign'],
                'period' => $canonicalPeriod,
                'category' => $data['category'],
                'period_key' => $data['period_key'],
                'language_id' => $data['language_id'],
            ],
            [
                'headline' => $data['headline'] ?: ucfirst($data['sign']) . ' Horoscope (' . $data['period_key'] . ')',
                'content_json' => $content,
                'source' => 'editorial',
                'is_published' => true,
            ]
        );

        // Immediately bust cached horoscope entries for this sign/date across rolling periods
        try {
            $store = Cache::store(config('seo.cache_store', 'seo_failover'));
            foreach (['daily', 'tomorrow', 'yesterday', 'weekly', 'monthly', 'yearly'] as $p) {
                foreach (['en', 'hi', 'mr', 'kn'] as $loc) {
                    $store->forget("seo:horoscope:{$data['sign']}:{$p}:{$data['category']}:{$data['period_key']}:{$loc}");
                }
            }
        } catch (\Throwable $e) {
        }

        $this->clearSeoCaches();
        return back()->with('success', "Horoscope entry saved for {$data['period_key']}. It will automatically appear in Tomorrow → Today → Yesterday based on date.");
    }

    public function storeAuthor(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'role' => 'required|in:writer,reviewer,sme',
            'credentials' => 'nullable|string|max:255',
            'bio_en' => 'nullable|string',
        ]);

        SeoAuthor::updateOrCreate(
            ['slug' => Str::slug($data['name'])],
            [
                'name' => $data['name'],
                'role' => $data['role'],
                'credentials' => $data['credentials'] ?? null,
                'bio_json' => ['en' => $data['bio_en'] ?? ''],
                'is_active' => true,
            ]
        );
        return back()->with('success', 'E-E-A-T Author saved.');
    }

    public function updateSettings(Request $request)
    {
        $engineGroups = [
            'astrology_engine_driver' => 'engine',
            'astrologyapi_user_id' => 'astrologyapi',
            'astrologyapi_api_key' => 'astrologyapi',
            'astrologyapi_base_url' => 'astrologyapi',
            'astrologyapi_access_token' => 'astrologyapi',
        ];

        foreach ($request->input('settings', []) as $key => $value) {
            $k = (string) $key;
            $val = is_string($value) ? trim($value) : null;

            // Never wipe encrypted secret keys on blank or masked submit
            if (SeoSetting::isSecretKey($k) && ($val === null || $val === '' || SeoSetting::isMaskedValue($val))) {
                continue;
            }

            // Never wipe existing non-empty settings if a totally empty array value was sent accidentally
            if ($val === null) {
                continue;
            }

            if ($k === 'astrologyapi_base_url' && $val !== '') {
                $val = rtrim($val, '/');
                $scheme = strtolower((string) parse_url($val, PHP_URL_SCHEME));
                $host = (string) parse_url($val, PHP_URL_HOST);
                if (! in_array($scheme, ['https', 'http'], true) || $host === '' || filter_var($val, FILTER_VALIDATE_URL) === false) {
                    return back()->withErrors(['settings.astrologyapi_base_url' => 'AstrologyAPI base URL must be a valid https:// or http:// URL.']);
                }
            }

            $group = $engineGroups[$k] ?? 'general';
            SeoSetting::setValue($k, $val, $group);
        }

        $this->clearSeoCaches();
        return back()->with('success', 'SEO & AstrologyAPI engine settings updated safely.');
    }

    public function clearCache()
    {
        $this->clearSeoCaches();
        return back()->with('success', 'SEO caches cleared.');
    }

    protected function saveTranslations(SeoPage $page, array $translations): void
    {
        foreach ($translations as $langId => $tr) {
            $title = trim((string) ($tr['title'] ?? ''));
            $fullPath = trim(strtolower((string) ($tr['full_path'] ?? '')), '/');
            if ($title === '' || $fullPath === '') {
                continue;
            }

            $faqs = null;
            if (!empty($tr['faqs_raw'])) {
                $decoded = json_decode((string) $tr['faqs_raw'], true);
                if (is_array($decoded)) {
                    $faqs = $decoded;
                }
            }

            $howto = null;
            if (!empty($tr['howto_steps_raw'])) {
                $decodedHowto = json_decode((string) $tr['howto_steps_raw'], true);
                if (is_array($decodedHowto)) {
                    $howto = $decodedHowto;
                }
            }

            $customSchema = null;
            if (!empty($tr['custom_schema_raw'])) {
                $decodedSchema = json_decode((string) $tr['custom_schema_raw'], true);
                if (is_array($decodedSchema)) {
                    $customSchema = $decodedSchema;
                }
            }

            SeoPageTranslation::updateOrCreate(
                ['seo_page_id' => $page->id, 'language_id' => (int) $langId],
                [
                    'slug' => basename($fullPath),
                    'full_path' => $fullPath,
                    'title' => $title,
                    'h1' => trim((string) ($tr['h1'] ?? $title)),
                    'subtitle' => trim((string) ($tr['subtitle'] ?? '')) ?: null,
                    'meta_title' => trim((string) ($tr['meta_title'] ?? '')) ?: null,
                    'meta_description' => trim((string) ($tr['meta_description'] ?? '')) ?: null,
                    'canonical_override' => trim((string) ($tr['canonical_override'] ?? '')) ?: null,
                    'intro_html' => $tr['intro_html'] ?? null,
                    'body_html' => $tr['body_html'] ?? null,
                    'faqs_json' => $faqs,
                    'howto_steps_json' => $howto,
                    'custom_schema_json' => $customSchema,
                    'status' => ($tr['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
                    'updated_by' => auth('admin')->id(),
                ]
            );
        }
    }

    protected function clearSeoCaches(): void
    {
        try {
            $store = Cache::store(config('seo.cache_store', 'seo_failover'));
            foreach (['en', 'hi', 'mr', 'kn'] as $code) {
                $store->forget("seo:nav:{$code}");
            }
            $store->forget('seo:sitemap:index');
        } catch (\Throwable $e) {
        }
    }
}
