<?php

use App\Http\Controllers\Admin\SeoDynamicContentController;
use App\Http\Controllers\Admin\SeoManagerController;
use App\Http\Controllers\SeoPublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dynamic SEO, Sitemap & Multi-Language Public Routes
|--------------------------------------------------------------------------
| Loaded cleanly from routes/web.php. Zero conflict with /api/* or /admin/*.
*/

// Sitemap Index & Grouped Sub-Sitemaps
Route::get('/sitemap.xml', [SeoPublicController::class, 'sitemapIndex'])->name('seo.sitemap.index');
Route::get('/sitemaps/{group}.xml', [SeoPublicController::class, 'sitemapGroup'])
    ->whereIn('group', ['pages', 'calculators', 'panchang', 'horoscope', 'astrologers', 'reference'])
    ->name('seo.sitemap.group');

// Duplicate Policy Route Consolidation (301 to canonical URLs)
Route::redirect('/page/about-us', '/about-us', 301);
Route::redirect('/page/privacy-policy', '/privacy-policy', 301);
Route::redirect('/page/terms-and-conditions', '/terms-and-conditions', 301);
Route::redirect('/page/payment-policy', '/payment-policy', 301);
Route::redirect('/page/customer-support', '/support', 301);

// Exact Competitor URL Parity Aliases (301 to single canonical URL — zero duplicate SEO)
Route::redirect('/freekundli', '/kundli', 301);
Route::redirect('/matchmaking', '/kundli-matching', 301);
// Exact Astrotalk Panchang Canonical Slugs (zero redirect loops; legacy /today & /tomorrow 301 here)
Route::get('/panchang/today-panchang', [SeoPublicController::class, 'showPanchangCanonical'])
    ->defaults('sourcePath', 'panchang/today')
    ->defaults('canonicalPath', 'panchang/today-panchang')
    ->name('seo.panchang.today-panchang');
Route::get('/panchang/tomorrow-panchang', [SeoPublicController::class, 'showPanchangCanonical'])
    ->defaults('sourcePath', 'panchang/tomorrow')
    ->defaults('canonicalPath', 'panchang/tomorrow-panchang')
    ->name('seo.panchang.tomorrow-panchang');
Route::get('/panchang/gowri-panchangam', [SeoPublicController::class, 'showPanchangCanonical'])
    ->defaults('sourcePath', 'kn/panchang/gowri-panchangam')
    ->defaults('canonicalPath', 'panchang/gowri-panchangam')
    ->name('seo.panchang.gowri-panchangam');
Route::get('/panchang/today', [SeoPublicController::class, 'redirectPanchangCanonical'])
    ->defaults('targetPath', '/panchang/today-panchang');
Route::get('/panchang/tomorrow', [SeoPublicController::class, 'redirectPanchangCanonical'])
    ->defaults('targetPath', '/panchang/tomorrow-panchang');
Route::redirect('/numerology/name-numerology-calculator', '/name-numerology-calculator', 301);
Route::get('/numerology-introduction', [SeoPublicController::class, 'showNumerologyIntroduction'])
    ->name('seo.numerology.introduction');
Route::redirect('/astrology-blog', '/blog', 301);
Route::redirect('/blogs', '/blog', 301);
Route::redirect('/blogs/{slug}', '/blog/{slug}', 301)->where('slug', '[A-Za-z0-9\-]+');
Route::get('/blog/search-json', [SeoPublicController::class, 'searchBlogsJson'])->name('seo.blog.search-json');
Route::get('/blog/{slug}', [SeoPublicController::class, 'showBlogPost'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('seo.blog.show');
// Legacy calculator URLs 301-redirect to exact Astrotalk canonical slugs
// Generic report page for ALL existing & future *-calculator tools
Route::match(['get', 'post'], '/{slug}/report', [SeoPublicController::class, 'showCalculatorReport'])
    ->where('slug', '[a-z0-9\-]+-calculator')
    ->name('seo.calculator.report');
Route::redirect('/atmakaraka-darakaraka-calculator', '/atmakaraka-and-darakaraka-calculator', 301);
Route::redirect('/ascendant-calculator', '/rising-ascendant-sign-calculator', 301);
Route::redirect('/rashi-calculator', '/rashi-moon-sign-calculator', 301);
Route::redirect('/nakshatra-calculator', '/nakshatra-birth-star-calculator', 301);
Route::redirect('/mangal-dosh-calculator', '/mangal-dosha-calculator', 301);
Route::redirect('/sade-sati-calculator', '/shani-sade-sati-calculator', 301);
Route::redirect('/numerology/vehicle-number-calculator', '/lucky-vehicle-number-calculator', 301);
Route::redirect('/numerology/lo-shu-grid-calculator', '/lo-shu-grid-calculator', 301);
Route::redirect('/numerology/mulank-calculator', '/mulank-calculator', 301);
Route::redirect('/numerology/destiny-number-calculator', '/destiny-number-calculator', 301);
Route::redirect('/numerology/mobile-number-calculator', '/mobile-number-numerology-calculator', 301);
Route::redirect('/numerology/lucky-name-calculator', '/lucky-name-numerology-calculator', 301);
Route::get('/horoscope/yearly-horoscope-2027/{sign}-horoscope-2027', [SeoPublicController::class, 'showYearly2027Sign'])
    ->whereIn('sign', ['aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo', 'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces'])
    ->name('seo.horoscope.yearly2027.sign');
Route::redirect('/horoscope/yearly-horoscope-2027/{sign}', '/horoscope/yearly-horoscope-2027/{sign}-horoscope-2027', 301)
    ->whereIn('sign', ['aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo', 'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces']);
Route::get('/horoscope/{periodSlug}/{sign}', [SeoPublicController::class, 'showPeriodSign'])
    ->whereIn('periodSlug', [
        'tomorrow-horoscope',
        'yesterday-horoscope',
        'weekly-horoscope',
        'monthly-horoscope',
        'yearly-horoscope',
        'daily-love-horoscope',
        'daily-career-horoscope',
        'daily-finance-horoscope',
        'daily-health-horoscope',
    ])
    ->whereIn('sign', ['aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo', 'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces'])
    ->name('seo.horoscope.period.sign');

// Zodiac Compatibility Sign & Pair Pages
Route::get('/compatibility/{sign1}/{sign2?}', [SeoPublicController::class, 'showCompatibility'])
    ->whereIn('sign1', ['aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo', 'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces'])
    ->whereIn('sign2', ['aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo', 'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces'])
    ->name('seo.compatibility.show');

// Admin SEO & Navigation Manager Routes (protected by existing admin middleware)
Route::prefix('admin/seo')->middleware('admin')->name('admin.seo.')->group(function () {
    Route::get('/', [SeoManagerController::class, 'index'])->name('pages.index');
    Route::get('/pages/create', [SeoManagerController::class, 'create'])->name('pages.create');
    Route::post('/pages', [SeoManagerController::class, 'store'])->name('pages.store');
    Route::get('/pages/{page}/edit', [SeoManagerController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [SeoManagerController::class, 'update'])->name('pages.update');
    Route::delete('/pages/{page}', [SeoManagerController::class, 'destroy'])->name('pages.destroy');

    Route::get('/menus', [SeoManagerController::class, 'menus'])->name('menus.index');
    Route::post('/menus/items', [SeoManagerController::class, 'storeMenuItem'])->name('menus.items.store');
    Route::delete('/menus/items/{item}', [SeoManagerController::class, 'destroyMenuItem'])->name('menus.items.destroy');

    Route::get('/redirects', [SeoManagerController::class, 'redirects'])->name('redirects.index');
    Route::post('/redirects', [SeoManagerController::class, 'storeRedirect'])->name('redirects.store');
    Route::delete('/redirects/{redirect}', [SeoManagerController::class, 'destroyRedirect'])->name('redirects.destroy');

    Route::get('/settings', [SeoManagerController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [SeoManagerController::class, 'updateSettings'])->name('settings.update');
    Route::post('/cities', [SeoManagerController::class, 'storeCity'])->name('cities.store');
    Route::post('/horoscopes', [SeoManagerController::class, 'storeHoroscope'])->name('horoscopes.store');
    Route::post('/authors', [SeoManagerController::class, 'storeAuthor'])->name('authors.store');
    Route::post('/cache/clear', [SeoManagerController::class, 'clearCache'])->name('cache.clear');

    // Phase 1: Tarot Cards (CRUD + Image Upload)
    Route::get('/tarot-cards', [SeoDynamicContentController::class, 'tarotIndex'])->name('tarot.index');
    Route::post('/tarot-cards', [SeoDynamicContentController::class, 'tarotStore'])->name('tarot.store');
    Route::put('/tarot-cards/{card}', [SeoDynamicContentController::class, 'tarotUpdate'])->name('tarot.update');
    Route::delete('/tarot-cards/{card}', [SeoDynamicContentController::class, 'tarotDestroy'])->name('tarot.destroy');

    // Phase 2: Zodiac Signs & Lucky Config
    Route::get('/zodiac-signs', [SeoDynamicContentController::class, 'zodiacIndex'])->name('zodiac.index');
    Route::put('/zodiac-signs/{sign}', [SeoDynamicContentController::class, 'zodiacUpdate'])->name('zodiac.update');

    // Phase 3: Page FAQs & Numerology 1–9 Cards
    Route::get('/blocks', [SeoDynamicContentController::class, 'blocksIndex'])->name('blocks.index');
    Route::post('/faqs', [SeoDynamicContentController::class, 'faqStore'])->name('faqs.store');
    Route::put('/faqs/{faq}', [SeoDynamicContentController::class, 'faqUpdate'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [SeoDynamicContentController::class, 'faqDestroy'])->name('faqs.destroy');
    Route::put('/numerology/{card}', [SeoDynamicContentController::class, 'numerologyUpdate'])->name('numerology.update');
});

// Dynamic Public SEO Catch-All (excludes api, admin, storage, up, page, about-us, privacy-policy, etc.)
Route::match(['get', 'post'], '/{path}', [SeoPublicController::class, 'show'])
    ->where('path', '^(?!api|admin|storage|build|css|js|images|webfonts|up|page|about-us|privacy-policy|terms-and-conditions|payment-policy|support|sitemap\.xml|sitemaps/|robots\.txt|favicon\.ico).*$')
    ->name('seo.public.show');
