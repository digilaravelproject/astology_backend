<?php

namespace App\Http\Controllers;

use App\Models\Astrologer;
use App\Models\Blog;
use App\Models\SeoPanchangCity;
use App\Services\AstrologyEngine\AstrologyEngineManager;
use App\Services\Calculators\CalculatorInputHelper;
use App\Services\Calculators\CalculatorRegistry;
use App\Services\Seo\HoroscopeService;
use App\Services\Seo\PanchangCacheService;
use App\Services\Seo\SeoMetaBuilderService;
use App\Services\Seo\SeoNavigationService;
use App\Services\Seo\SeoPageResolverService;
use App\Services\Seo\SeoSchemaBuilderService;
use App\Services\Seo\SitemapGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SeoPublicController extends Controller
{
    public function __construct(
        protected SeoPageResolverService $resolver,
        protected SeoMetaBuilderService $metaBuilder,
        protected SeoSchemaBuilderService $schemaBuilder,
        protected SeoNavigationService $navService,
        protected SitemapGeneratorService $sitemapService,
        protected PanchangCacheService $panchangService,
        protected HoroscopeService $horoscopeService,
        protected CalculatorRegistry $calculatorRegistry,
        protected AstrologyEngineManager $engine
    ) {}

    public function sitemapIndex()
    {
        return response($this->sitemapService->getCachedIndexXml(), 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    public function sitemapGroup(string $group)
    {
        $xml = $this->sitemapService->buildGroupXml($group);
        abort_if($xml === '', 404);
        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    public function showYearly2027Sign(Request $request, string $sign)
    {
        return $this->renderDynamicHoroscopeSign($sign, 'yearly-horoscope-2027', 'yearly', '2027', 'Horoscope 2027', "/horoscope/yearly-horoscope-2027/{$sign}-horoscope-2027");
    }

    public function showPeriodSign(Request $request, string $periodSlug, string $sign)
    {
        $map = [
            'tomorrow-horoscope'      => ['tomorrow',  'general', 'Tomorrow Horoscope'],
            'yesterday-horoscope'     => ['yesterday', 'general', 'Yesterday Horoscope'],
            'weekly-horoscope'        => ['weekly',    'general', 'Weekly Horoscope'],
            'monthly-horoscope'       => ['monthly',   'general', 'Monthly Horoscope'],
            'yearly-horoscope'        => ['yearly',    'general', 'Yearly Horoscope'],
            'daily-love-horoscope'    => ['daily',     'love',    'Daily Love Horoscope'],
            'daily-career-horoscope'  => ['daily',     'career',  'Daily Career Horoscope'],
            'daily-finance-horoscope' => ['daily',     'finance', 'Daily Finance Horoscope'],
            'daily-health-horoscope'  => ['daily',     'health',  'Daily Health Horoscope'],
        ];

        [$period, $category, $label] = $map[$periodSlug] ?? [str_replace('-horoscope', '', $periodSlug), 'general', ucfirst(str_replace('-horoscope', '', $periodSlug)) . ' Horoscope'];

        return $this->renderDynamicHoroscopeSign($sign, $periodSlug, $period, null, $label, "/horoscope/{$periodSlug}/{$sign}", $category);
    }

    public function showCompatibility(Request $request, string $sign1, ?string $sign2 = null)
    {
        $compatSign1 = strtolower($sign1);
        $compatSign2 = $sign2 ? strtolower($sign2) : null;

        $resolved = $this->resolver->resolve('compatibility');
        abort_if(!$resolved || $resolved['type'] !== 'page', 404);

        $page = $resolved['page'];
        $translation = clone $resolved['translation'];
        if ($compatSign2) {
            $translation->h1 = ucfirst($compatSign1) . ' & ' . ucfirst($compatSign2) . ' Compatibility';
            $translation->title = $translation->h1;
            $canonicalPath = "/compatibility/{$compatSign1}/{$compatSign2}";
        } else {
            $translation->h1 = ucfirst($compatSign1) . ' Compatibility';
            $translation->title = $translation->h1;
            $canonicalPath = "/compatibility/{$compatSign1}";
        }

        $locale = $resolved['locale'];
        $localeCode = strtolower($locale?->code ?? 'en');
        app()->setLocale($localeCode);
        $isFallback = false;

        $breadcrumbs = $this->resolver->buildBreadcrumbs($page, $locale?->id ?? $page->default_language_id);
        $meta = $this->metaBuilder->build($page, $translation, $canonicalPath, $isFallback);
        $schemas = $this->schemaBuilder->build($page, $translation, $meta, $breadcrumbs);
        $menus = $this->navService->getMenusForLocale($localeCode);

        try {
            $sidebarAstrologers = Astrologer::with('user')
                ->where('status', 'approved')
                ->orderByDesc('is_online')
                ->orderByDesc('created_at')
                ->take(5)
                ->get();
        } catch (\Throwable $e) {
            $sidebarAstrologers = collect();
        }

        return view('seo.templates.compatibility', compact(
            'page', 'translation', 'locale', 'localeCode', 'isFallback',
            'breadcrumbs', 'meta', 'schemas', 'menus',
            'compatSign1', 'compatSign2', 'sidebarAstrologers'
        ));
    }

    protected function renderDynamicHoroscopeSign(string $sign, string $hubSlug, string $period, ?string $periodKey, string $label, string $canonicalPath, string $category = 'general')
    {
        $sign = strtolower($sign);
        $resolved = $this->resolver->resolve("horoscope/{$hubSlug}");
        abort_if(!$resolved || $resolved['type'] !== 'page', 404);

        $page = $resolved['page'];
        $translation = clone $resolved['translation'];
        $signTitle = ucfirst($sign);
        $translation->h1 = "{$signTitle} {$label}";
        $translation->title = "{$signTitle} {$label}";
        $translation->subtitle = $category === 'general'
            ? "Detailed Vedic {$period} predictions for {$signTitle} across love, career, finance, and health."
            : "Detailed Vedic {$period} {$category} predictions for {$signTitle} with guidance for today.";

        $locale = $resolved['locale'];
        $localeCode = strtolower($locale?->code ?? 'en');
        app()->setLocale($localeCode);
        $isFallback = false;

        $breadcrumbs = $this->resolver->buildBreadcrumbs($page, $locale?->id ?? $page->default_language_id);
        $meta = $this->metaBuilder->build($page, $translation, $canonicalPath, $isFallback);
        $schemas = $this->schemaBuilder->build($page, $translation, $meta, $breadcrumbs);
        $menus = $this->navService->getMenusForLocale($localeCode);

        $singleSign = $sign;
        $horoscope = $this->horoscopeService->getEntry($sign, $period, $category, $localeCode, $periodKey);

        try {
            $sidebarAstrologers = Astrologer::with('user')
                ->where('status', 'approved')
                ->orderByDesc('created_at')
                ->take(3)
                ->get();
        } catch (\Throwable $e) {
            $sidebarAstrologers = collect();
        }

        return view('seo.templates.horoscope', compact(
            'page', 'translation', 'locale', 'localeCode', 'isFallback',
            'breadcrumbs', 'meta', 'schemas', 'menus',
            'singleSign', 'horoscope', 'sidebarAstrologers'
        ));
    }

    public function searchBlogsJson(Request $request)
    {
        $blogService = app(\App\Services\BlogService::class);
        $data = $blogService->searchPublicJson([
            'q' => (string) $request->query('q', ''),
            'category' => (string) $request->query('category', ''),
            'lang' => (string) $request->query('lang', ''),
        ], 12);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ])->header('Cache-Control', 'public, max-age=120');
    }

    public function showBlogPost(string $slug)
    {
        $blogService = app(\App\Services\BlogService::class);
        $blog = $blogService->getActiveBlogBySlug($slug);
        if (!$blog) {
            abort(404);
        }

        $blogService->recordView($blog, request()->ip());

        $relatedBlogs = $blogService->getRelatedBlogs($blog, 4);
        $trendingBlogs = \App\Models\Blog::where('is_active', true)
            ->where('id', '!=', $blog->id)
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();
        $recentBlogs = \App\Models\Blog::where('is_active', true)
            ->where('id', '!=', $blog->id)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(4)
            ->get();
        if ($recentBlogs->isEmpty()) {
            $recentBlogs = \App\Models\Blog::where('is_active', true)
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->take(4)
                ->get();
        }
        $blogCategories = $blogService->getPublicCategoriesWithCounts();
        $sidebarAstrologers = collect();
        try {
            $sidebarAstrologers = Astrologer::with('user')
                ->where('status', 'approved')
                ->orderByDesc('is_online')
                ->orderByDesc('created_at')
                ->take(5)
                ->get();
        } catch (\Throwable) {
        }

        $baseUrl = rtrim((string) config('seo.canonical_url', config('app.url')), '/');
        $canonical = $blog->canonical_url ?: ($baseUrl . '/blog/' . ($blog->slug ?: $blog->id));
        $metaTitle = $blog->meta_title ?: $blog->title;
        $metaDesc = $blog->meta_description ?: ($blog->subtitle ?: \Illuminate\Support\Str::limit(strip_tags((string) ($blog->tldr ?: $blog->content)), 155));

        $schemas = [[
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $blog->title,
            'description' => $metaDesc,
            'image' => $blog->blog_image ? [$blog->blog_image_url] : [],
            'author' => ['@type' => 'Person', 'name' => $blog->author ?: 'Surya Path Editorial Team'],
            'datePublished' => optional($blog->published_at ?? $blog->created_at)->toAtomString(),
            'dateModified' => optional($blog->updated_at ?? $blog->created_at)->toAtomString(),
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonical],
            'publisher' => ['@type' => 'Organization', 'name' => 'Surya Path Kundli', 'url' => $baseUrl],
        ]];

        if (!empty($blog->faqs) && is_array($blog->faqs)) {
            $faqEntities = [];
            foreach ($blog->faqs as $f) {
                if (!empty($f['question']) && !empty($f['answer'])) {
                    $faqEntities[] = [
                        '@type' => 'Question',
                        'name' => $f['question'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
                    ];
                }
            }
            if (!empty($faqEntities)) {
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqEntities,
                ];
            }
        }

        $baseTitle = trim((string) ($blog->meta_title ?: $blog->title));
        $finalTitle = stripos($baseTitle, 'Surya Path') !== false
            ? $baseTitle
            : ($baseTitle . ' | Surya Path Kundli');

        return view('seo.templates.blog_show', [
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
            'trendingBlogs' => $trendingBlogs,
            'recentBlogs' => $recentBlogs,
            'blogCategories' => $blogCategories,
            'sidebarAstrologers' => $sidebarAstrologers,
            'meta' => [
                'title' => $finalTitle,
                'description' => $metaDesc,
                'canonical' => $canonical,
                'robots' => $blog->robots ?: 'index,follow',
                'og_image' => $blog->blog_image ? $blog->blog_image_url : null,
                'site_name' => 'Surya Path Kundli',
            ],
            'schemas' => $schemas,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Blog', 'url' => url('/blog')],
                ['name' => $blog->title, 'url' => url()->current()],
            ],
        ]);
    }

    public function showCalculatorReport(Request $request, string $slug)
    {
        $slug = ltrim($slug, '/');
        $sessionKey = "calculator_report.{$slug}";

        if ($request->isMethod('post')) {
            $params = CalculatorInputHelper::normalizeDateFields(
                CalculatorInputHelper::cleanParams($request->except(['_token', '_method']))
            );

            if (empty($params)) {
                return redirect('/' . $slug);
            }

            session([$sessionKey => $params]);

            return redirect('/' . $slug . '/report');
        }

        $queryParams = CalculatorInputHelper::cleanParams($request->query());

        $reportInput = !empty($queryParams) ? $queryParams : session($sessionKey, []);

        if (empty($reportInput) || !is_array($reportInput)) {
            return redirect('/' . $slug);
        }

        $reportInput = CalculatorInputHelper::normalizeDateFields($reportInput);

        $request->merge($reportInput);
        $request->attributes->set('calculator_report_page', true);
        $request->attributes->set(
            'calculator_report_share_url',
            url('/' . $slug . '/report') . '?' . http_build_query($reportInput)
        );

        return $this->show($request, $slug);
    }

    public function showPanchangCanonical(Request $request, string $sourcePath = 'panchang/today', string $canonicalPath = 'panchang/today-panchang')
    {
        $cleanCanonical = ltrim($canonicalPath, '/');
        $cleanSource = ltrim($sourcePath, '/');

        $request->attributes->set('panchang_canonical_path', $cleanCanonical);
        $request->attributes->set('skip_seo_redirect', true);

        // If the primary sourcePath is missing in DB, fall back to canonicalPath directly
        $targetPath = $this->resolver->resolve($cleanSource, true)
            ? $cleanSource
            : $cleanCanonical;

        return $this->show($request, $targetPath);
    }

    public function redirectPanchangCanonical(Request $request, string $targetPath = '/panchang/today-panchang')
    {
        $query = $request->getQueryString();
        $url = '/' . ltrim($targetPath, '/') . ($query ? '?' . $query : '');

        return redirect($url, 301);
    }

    public function showNumerologyIntroduction(Request $request)
    {
        $request->attributes->set('panchang_canonical_path', 'numerology-introduction');
        $request->attributes->set('skip_seo_redirect', true);

        $targetPath = $this->resolver->resolve('numerology-introduction', true)
            ? 'numerology-introduction'
            : 'numerology';

        return $this->show($request, $targetPath);
    }

    public function show(Request $request, string $path)
    {
        $skipRedirects = (bool) $request->attributes->get('skip_seo_redirect', false);
        $resolved = $this->resolver->resolve($path, $skipRedirects);
        abort_if(!$resolved, 404);

        if ($resolved['type'] === 'redirect') {
            if ($resolved['status'] === 410) {
                abort(410);
            }
            return redirect($resolved['to'], $resolved['status']);
        }

        $page = $resolved['page'];
        $translation = $resolved['translation'];
        $locale = $resolved['locale'];
        $localeCode = strtolower($locale?->code ?? 'en');
        app()->setLocale($localeCode);
        $isFallback = $resolved['is_fallback'];

        $canonicalPath = (string) ($request->attributes->get('panchang_canonical_path') ?: $resolved['canonical_path']);
        $breadcrumbs = $this->resolver->buildBreadcrumbs($page, $locale?->id ?? $page->default_language_id);
        $meta = $this->metaBuilder->build($page, $translation, $canonicalPath, $isFallback);
        $schemas = $this->schemaBuilder->build($page, $translation, $meta, $breadcrumbs);
        $menus = $this->navService->getMenusForLocale($localeCode);

        $viewData = compact('page', 'translation', 'locale', 'localeCode', 'isFallback', 'breadcrumbs', 'meta', 'schemas', 'menus');

        // Dynamic context per page type
        $config = $page->config_json ?? [];
        switch ($page->page_type) {
            case 'panchang':
                $cities = SeoPanchangCity::where('is_active', true)
                    ->whereRaw('LOWER(name) != ?', ['odisha'])
                    ->whereRaw('LOWER(slug) != ?', ['odisha'])
                    ->orderBy('sort_order')
                    ->get();
                $citySlug = strtolower(trim((string) $request->query('city', $config['city'] ?? 'mumbai')));
                $city = ($citySlug !== '' && $citySlug !== 'odisha')
                    ? $cities->firstWhere('slug', $citySlug)
                    : null;
                $city = $city ?? $cities->first();
                $panchangMode = (string) ($config['mode'] ?? 'today');
                $panchangElement = isset($config['element']) ? (string) $config['element'] : null;
                $defaultDate = $panchangMode === 'tomorrow'
                    ? now('Asia/Kolkata')->addDay()->toDateString()
                    : now('Asia/Kolkata')->toDateString();
                $rawDate = trim((string) $request->query('date', $defaultDate));
                try {
                    $date = $rawDate !== '' ? \Carbon\Carbon::parse($rawDate, 'Asia/Kolkata')->toDateString() : $defaultDate;
                } catch (\Throwable) {
                    $date = $defaultDate;
                }
                $viewData['city'] = $city;
                $viewData['date'] = $date;
                $viewData['panchangMode'] = $panchangMode;
                $viewData['panchangElement'] = $panchangElement;
                $viewData['cities'] = $cities;
                $viewData['canonicalPanchangBase'] = '/' . ltrim($canonicalPath, '/');
                $viewData['panchang'] = $city ? $this->panchangService->getForCityAndDate($city, $date, $localeCode) : null;
                try {
                    $viewData['sidebarAstrologers'] = Astrologer::with('user')
                        ->where('status', 'approved')
                        ->orderByDesc('created_at')
                        ->take(3)
                        ->get();
                } catch (\Throwable $e) {
                    $viewData['sidebarAstrologers'] = collect();
                }
                break;

            case 'horoscope':
            case 'year_hub':
                $period = $config['period'] ?? 'daily';
                $category = $config['category'] ?? 'general';
                $periodKey = $config['period_key'] ?? null;
                if (!empty($config['sign'])) {
                    $viewData['singleSign'] = $config['sign'];
                    $viewData['horoscope'] = $this->horoscopeService->getEntry($config['sign'], $period, $category, $localeCode, $periodKey);
                } else {
                    $viewData['horoscopes'] = $this->horoscopeService->getAllSigns($period, $category, $localeCode);
                }
                try {
                    $viewData['sidebarAstrologers'] = Astrologer::with('user')
                        ->where('status', 'approved')
                        ->orderByDesc('created_at')
                        ->take(3)
                        ->get();
                } catch (\Throwable $e) {
                    $viewData['sidebarAstrologers'] = collect();
                }
                break;

            case 'calculator':
            case 'hub':
                $handlerKey = $page->service_handler ?? ($config['handler'] ?? null);
                $viewData['calculatorKey'] = $handlerKey;
                $viewData['calcSupported'] = $handlerKey && $this->calculatorRegistry->has($handlerKey);
                $viewData['calcResult'] = null;
                $viewData['isReportPage'] = (bool) $request->attributes->get('calculator_report_page', false);
                $viewData['reportShareUrl'] = $request->attributes->get('calculator_report_share_url');
                if ($viewData['isReportPage']) {
                    $viewData['meta']['robots'] = 'noindex,follow';
                }
                if ($viewData['calcSupported'] && ($request->isMethod('post') || $viewData['isReportPage'])) {
                    $target = $this->calculatorRegistry->resolve($handlerKey);
                    $calcInstance = app($target['class']);
                    $rules = method_exists($calcInstance, 'getValidationRules') ? $calcInstance->getValidationRules() : [];
                    $validator = Validator::make($request->all(), $rules);
                    if ($validator->fails()) {
                        if ($viewData['isReportPage']) {
                            return redirect('/' . ltrim($path, '/'))->withErrors($validator)->withInput();
                        }
                        $viewData['calcErrors'] = $validator->errors();
                    } else {
                        try {
                            $dispatchInput = $request->all();
                            if (!empty($dispatchInput['place']) && is_string($dispatchInput['place'])) {
                                $coords = $this->resolveCityCoordinates($dispatchInput['place']);
                                $dispatchInput['lat'] = $coords['lat'];
                                $dispatchInput['lng'] = $coords['lng'];
                                $dispatchInput['timezone'] = $coords['timezone'];
                            }
                            $viewData['calcResult'] = $this->calculatorRegistry->dispatch($handlerKey, $dispatchInput);
                        } catch (\InvalidArgumentException $e) {
                            if ($viewData['isReportPage']) {
                                return redirect('/' . ltrim($path, '/'))
                                    ->withErrors(['dob' => $e->getMessage()])
                                    ->withInput();
                            }
                            $viewData['calcErrors'] = new \Illuminate\Support\MessageBag(['dob' => $e->getMessage()]);
                        }
                    }
                }
                if ($page->template_view === 'seo.templates.astrologers') {
                    $viewData = array_merge($viewData, $this->loadAstrologersDirectoryData($config));
                }
                break;

            case 'astrologer_category':
                $viewData = array_merge($viewData, $this->loadAstrologersDirectoryData($config));
                break;

            case 'kundli':
                $viewData['kundliResult'] = null;
                if ($request->isMethod('post')) {
                    $validated = $request->validate([
                        'name' => 'required|string|max:120',
                        'birth_date' => 'required|date',
                        'birth_time' => 'nullable|string|max:10',
                        'birth_place' => 'required|string|max:160',
                        'gender' => 'nullable|in:male,female,other',
                    ]);
                    $coords = $this->resolveCityCoordinates($validated['birth_place']);
                    $viewData['kundliResult'] = $this->engine->driver()->getKundli([
                        'name' => $validated['name'],
                        'date' => $validated['birth_date'],
                        'birth_date' => $validated['birth_date'],
                        'time' => $validated['birth_time'] ?: '12:00',
                        'birth_time' => $validated['birth_time'] ?: '12:00',
                        'place' => $validated['birth_place'],
                        'birth_place' => $validated['birth_place'],
                        'gender' => $validated['gender'] ?? 'male',
                        'lat' => $coords['lat'],
                        'lng' => $coords['lng'],
                        'timezone' => $coords['timezone'],
                    ], $localeCode);
                }
                break;

            case 'matchmaking':
                $viewData['matchResult'] = null;
                if ($request->isMethod('post')) {
                    $validated = $request->validate([
                        'male_name' => 'required|string|max:120',
                        'male_dob' => 'required|date',
                        'male_time' => 'nullable|string|max:10',
                        'male_place' => 'required|string|max:160',
                        'female_name' => 'required|string|max:120',
                        'female_dob' => 'required|date',
                        'female_time' => 'nullable|string|max:10',
                        'female_place' => 'required|string|max:160',
                    ]);
                    $maleCoords = $this->resolveCityCoordinates($validated['male_place']);
                    $femaleCoords = $this->resolveCityCoordinates($validated['female_place']);
                    $viewData['matchResult'] = $this->engine->driver()->getKundliMatching(
                        [
                            'name' => $validated['male_name'],
                            'date' => $validated['male_dob'],
                            'birth_date' => $validated['male_dob'],
                            'time' => $validated['male_time'] ?: '12:00',
                            'birth_time' => $validated['male_time'] ?: '12:00',
                            'place' => $validated['male_place'],
                            'lat' => $maleCoords['lat'],
                            'lng' => $maleCoords['lng'],
                            'timezone' => $maleCoords['timezone'],
                        ],
                        [
                            'name' => $validated['female_name'],
                            'date' => $validated['female_dob'],
                            'birth_date' => $validated['female_dob'],
                            'time' => $validated['female_time'] ?: '12:00',
                            'birth_time' => $validated['female_time'] ?: '12:00',
                            'place' => $validated['female_place'],
                            'lat' => $femaleCoords['lat'],
                            'lng' => $femaleCoords['lng'],
                            'timezone' => $femaleCoords['timezone'],
                        ],
                        $localeCode
                    );
                }
                break;

            case 'blog_hub':
                $blogService = app(\App\Services\BlogService::class);
                $activeType = (string) $request->query('type', '');
                $activeCategory = (string) $request->query('category', '');
                $activeLang = (string) $request->query('lang', '');
                $searchQuery = (string) $request->query('q', '');
                $viewData['blogs'] = $blogService->getPublicPaginated([
                    'q' => $searchQuery,
                    'type' => $activeType,
                    'category' => $activeCategory,
                    'lang' => $activeLang,
                ], 12);
                $viewData['activeType'] = $activeType;
                $viewData['activeCategory'] = $activeCategory;
                $viewData['activeLang'] = $activeLang;
                $viewData['searchQuery'] = $searchQuery;
                $viewData['blogCategories'] = $blogService->getPublicCategoriesWithCounts($activeLang ?: null);
                $viewData['blogTotalCount'] = $blogService->getTotalPublishedCount($activeLang ?: null);
                $viewData['blogLanguages'] = $blogService->getPublicLanguagesWithCounts();
                break;
        }

        $viewName = view()->exists($page->template_view) ? $page->template_view : 'seo.templates.page';
        if (in_array($viewName, ['seo.templates.kundli', 'seo.templates.matchmaking', 'seo.templates.compatibility', 'seo.templates.tarot', 'seo.templates.calculator', 'seo.templates.blog', 'seo.templates.panchang'], true) && empty($viewData['sidebarAstrologers'])) {
            try {
                $candidates = Astrologer::with('user')
                    ->where('status', 'approved')
                    ->orderByDesc('is_online')
                    ->orderByDesc('created_at')
                    ->take(20)
                    ->get();
                $viewData['sidebarAstrologers'] = CalculatorInputHelper::filterPublicAstrologers($candidates, 5);
            } catch (\Throwable $e) {
                $viewData['sidebarAstrologers'] = collect();
            }
        }
        return view($viewName, $viewData);
    }

    /**
     * Load approved astrologers, trending sidebar, filter facets, and optional specialty/language filtering.
     */
    protected function loadAstrologersDirectoryData(array $config): array
    {
        try {
            $allApproved = Astrologer::with('user')
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->where('status', 'approved')
                ->orderByDesc('is_online')
                ->orderByDesc('po_at_5_enabled')
                ->orderByDesc('reviews_count')
                ->orderByDesc('created_at')
                ->take(60)
                ->get();
            $totalCount = Astrologer::where('status', 'approved')->count();
            $onlineCount = Astrologer::where('status', 'approved')->where('is_online', true)->count();

            $skillSet = [];
            $langSet = [];
            foreach ($allApproved as $a) {
                $aSkills = is_array($a->areas_of_expertise) ? $a->areas_of_expertise : (json_decode((string) $a->areas_of_expertise, true) ?: []);
                foreach ($aSkills as $s) {
                    $s = trim((string) $s);
                    if ($s !== '') {
                        $skillSet[strtolower($s)] = $s;
                    }
                }
                $aLangs = is_array($a->languages) ? $a->languages : (json_decode((string) $a->languages, true) ?: []);
                foreach ($aLangs as $l) {
                    $l = trim((string) $l);
                    if ($l !== '') {
                        $langSet[strtolower($l)] = $l;
                    }
                }
            }
            ksort($skillSet);
            ksort($langSet);

            $specialtySlug = strtolower(trim((string) ($config['specialty'] ?? $config['filter'] ?? '')));
            $specialtyMatchFallback = false;
            $activeSpecialtyLabel = null;
            $displayed = $allApproved;

            if ($specialtySlug !== '') {
                $activeSpecialtyLabel = ucwords(str_replace('-', ' ', $specialtySlug));
                $keywordMap = [
                    'love-astrologer' => ['love', 'relationship'],
                    'marriage-astrologer' => ['marriage', 'kundli', 'match'],
                    'career-astrologer' => ['career', 'job'],
                    'finance-astrologer' => ['finance', 'wealth', 'money'],
                    'health-astrologer' => ['health', 'medical'],
                    'business-astrologer' => ['business'],
                    'vedic-astrologer' => ['vedic'],
                    'kp-astrology' => ['kp'],
                    'lal-kitab-astrology' => ['lal kitab'],
                    'nadi-astrology' => ['nadi'],
                    'tarot-reading' => ['tarot'],
                    'prashana-astrology' => ['prashna', 'prashana'],
                    'psychic-reader' => ['psychic'],
                    'feng-shui-consultant' => ['feng shui'],
                    'fortune-astrologer' => ['fortune'],
                    'reiki-master' => ['reiki'],
                    'vastu' => ['vastu', 'vaastu'],
                    'numerology' => ['numerology'],
                    'palmistry' => ['palmistry', 'palm'],
                    'female-astrologer' => ['female'],
                    'hindi' => ['hindi'],
                    'marathi' => ['marathi'],
                    'mumbai' => ['mumbai'],
                ];
                $keywords = $keywordMap[$specialtySlug] ?? [str_replace(['-astrologer', '-astrology', '-consultant', '-'], ['', '', '', ' '], $specialtySlug)];
                $keywords = array_values(array_filter(array_map(fn ($k) => trim(strtolower($k)), $keywords)));

                if (!empty($keywords)) {
                    $matched = $allApproved->filter(function ($a) use ($keywords) {
                        $aSkills = is_array($a->areas_of_expertise) ? $a->areas_of_expertise : (json_decode((string) $a->areas_of_expertise, true) ?: []);
                        $aLangs = is_array($a->languages) ? $a->languages : (json_decode((string) $a->languages, true) ?: []);
                        $haystack = strtolower(implode(' ', array_merge(
                            $aSkills,
                            $aLangs,
                            [(string) ($a->bio ?? ''), (string) ($a->user?->name ?? '')]
                        )));
                        foreach ($keywords as $kw) {
                            if ($kw !== '' && str_contains($haystack, $kw)) {
                                return true;
                            }
                        }
                        return false;
                    })->values();

                    if ($matched->isNotEmpty()) {
                        $displayed = $matched;
                    } else {
                        $specialtyMatchFallback = true;
                    }
                }
            }

            return [
                'astrologers' => $displayed,
                'trendingAstrologers' => $allApproved->take(5),
                'totalAstrologersCount' => $totalCount,
                'onlineAstrologersCount' => $onlineCount,
                'filterSkills' => array_values($skillSet),
                'filterLanguages' => array_values($langSet),
                'specialtyMatchFallback' => $specialtyMatchFallback,
                'activeSpecialtyLabel' => $activeSpecialtyLabel,
            ];
        } catch (\Throwable $e) {
            return [
                'astrologers' => collect(),
                'trendingAstrologers' => collect(),
                'totalAstrologersCount' => 0,
                'onlineAstrologersCount' => 0,
                'filterSkills' => [],
                'filterLanguages' => [],
                'specialtyMatchFallback' => false,
                'activeSpecialtyLabel' => null,
            ];
        }
    }

    /**
     * Best-effort lookup of city coordinates from seeded seo_panchang_cities (no external API call).
     */
    protected function resolveCityCoordinates(string $place): array
    {
        $clean = trim(strtolower(explode(',', $place)[0] ?? $place));
        if ($clean !== '') {
            try {
                $city = SeoPanchangCity::where('is_active', true)
                    ->where(function ($q) use ($clean) {
                        $q->whereRaw('LOWER(slug) = ?', [$clean])
                          ->orWhereRaw('LOWER(name) = ?', [$clean])
                          ->orWhereRaw('LOWER(name) LIKE ?', [$clean . '%']);
                    })
                    ->first();
                if ($city) {
                    return [
                        'lat' => (float) $city->latitude,
                        'lng' => (float) $city->longitude,
                        'timezone' => $city->timezone ?: 'Asia/Kolkata',
                    ];
                }
            } catch (\Throwable $e) {
            }
        }

        return ['lat' => 28.6139, 'lng' => 77.2090, 'timezone' => 'Asia/Kolkata'];
    }
}
