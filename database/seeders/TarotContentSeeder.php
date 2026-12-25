<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class TarotContentSeeder extends Seeder
{
    public function run(): void
    {
        $html = <<<'HTML'
<section class="space-y-7">
    <div>
        <h2>How to Read Tarot Cards</h2>
        <p>Tarot reading uses a traditional <strong>78-card deck</strong> divided into <strong>22 Major Arcana</strong> and <strong>56 Minor Arcana</strong> cards to offer intuitive insight into your past, present, and unfolding future. Focus calmly on a clear question, draw a card, and notice how its imagery, keywords, and upright or reversed orientation mirror your current situation.</p>
    </div>

    <div>
        <h2>Major Arcana vs Minor Arcana</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-3 font-semibold">Feature</th>
                        <th class="px-4 py-3 font-semibold">Major Arcana (22 Cards)</th>
                        <th class="px-4 py-3 font-semibold">Minor Arcana (56 Cards)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 font-medium">Focus</td><td class="px-4 py-2.5">Major life lessons &amp; karmic themes</td><td class="px-4 py-2.5">Everyday events, feelings &amp; choices</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Structure</td><td class="px-4 py-2.5">Numbered 0 (The Fool) to XXI (The World)</td><td class="px-4 py-2.5">4 suits × 14 cards each</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Timeframe</td><td class="px-4 py-2.5">Long-term turning points</td><td class="px-4 py-2.5">Short-term day-to-day guidance</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Popular Tarot Spreads Compared</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-white/10 mt-3">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-amber-50/90 dark:bg-white/10 border-b border-stone-200 dark:border-white/10">
                        <th class="px-4 py-3 font-semibold">Spread</th>
                        <th class="px-4 py-3 font-semibold">Cards</th>
                        <th class="px-4 py-3 font-semibold">Best For</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-white/10">
                    <tr><td class="px-4 py-2.5 font-medium">One Card Reading</td><td class="px-4 py-2.5">1</td><td class="px-4 py-2.5">Daily focus &amp; quick Yes/No clarity</td></tr>
                    <tr class="bg-stone-50/60 dark:bg-white/5"><td class="px-4 py-2.5 font-medium">Three Card Spread</td><td class="px-4 py-2.5">3</td><td class="px-4 py-2.5">Past, Present &amp; Future trajectory</td></tr>
                    <tr><td class="px-4 py-2.5 font-medium">Celtic Cross</td><td class="px-4 py-2.5">10</td><td class="px-4 py-2.5">Deep life-situation &amp; outcome insight</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Frequently Asked Questions</h2>
        <h3>Is online Tarot card reading accurate?</h3>
        <p>Online Tarot provides thoughtful reflection and perspective. For personalized readings tailored to your exact question, you can always <a href="/chat-with-astrologer">consult a verified Tarot reader</a>.</p>
        <h3>What does a Reversed Tarot card mean?</h3>
        <p>A reversed card usually invites you to look inward—highlighting a delay, blockage, or gentle reminder to restore balance before moving ahead.</p>
    </div>
</section>
HTML;

        $t = SeoPageTranslation::where('slug', 'tarot')->orWhere('full_path', 'tarot')->first();
        if ($t) {
            $t->update([
                'title' => 'Tarot Cards Reading',
                'h1' => 'Tarot Cards Reading',
                'subtitle' => 'Draw your free Tarot card online for instant clarity on love, career, finances, and yes/no questions.',
                'body_html' => $html,
            ]);
            SeoPage::where('id', $t->seo_page_id)->update(['template_view' => 'seo.templates.tarot']);
            $this->command?->info('Updated tarot page template & body_html (' . strlen($html) . ' bytes).');
        }

        try {
            Cache::store(config('seo.cache_store', 'seo_failover'))->flush();
        } catch (\Throwable $e) {
        }
        try {
            Cache::flush();
        } catch (\Throwable $e) {
        }
    }
}
