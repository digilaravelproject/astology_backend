<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoNumerologyCard;
use App\Models\SeoPageFaq;
use App\Models\SeoTarotCard;
use App\Models\SeoZodiacSign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeoDynamicContentController extends Controller
{
    protected function flushSeoCache(): void
    {
        try {
            Cache::store(config('seo.cache_store', 'seo_failover'))->flush();
        } catch (\Throwable $e) {
        }
        try {
            Cache::flush();
        } catch (\Throwable $e) {
        }
    }

    // ─── TAROT CARDS (CRUD + DIRECT IMAGE UPLOAD) ─────────────────

    public function tarotIndex()
    {
        $cards = SeoTarotCard::orderBy('arcana_type')->orderBy('sort_order')->orderBy('id')->get();
        return view('admin.seo.tarot_cards', compact('cards'));
    }

    public function tarotStore(Request $request)
    {
        $data = $request->validate([
            'numeral' => 'required|string|max:16',
            'name' => 'required|string|max:120',
            'arcana_type' => 'required|in:major,minor',
            'suit' => 'nullable|string|max:40',
            'icon_class' => 'nullable|string|max:80',
            'keywords' => 'nullable|string|max:255',
            'yes_no' => 'required|in:Yes,No,Maybe',
            'upright_meaning' => 'nullable|string',
            'reversed_meaning' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $slug = Str::slug($data['name']);
        $card = SeoTarotCard::firstOrNew(['slug' => $slug]);
        $card->fill([
            'numeral' => $data['numeral'],
            'name' => $data['name'],
            'arcana_type' => $data['arcana_type'],
            'suit' => $data['suit'] ?? null,
            'icon_class' => $data['icon_class'] ?: 'fa-star',
            'keywords' => $data['keywords'] ?? null,
            'yes_no' => $data['yes_no'],
            'upright_meaning' => $data['upright_meaning'] ?? null,
            'reversed_meaning' => $data['reversed_meaning'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        if ($request->hasFile('image')) {
            if ($card->image_path && Storage::disk('public')->exists($card->image_path)) {
                Storage::disk('public')->delete($card->image_path);
            }
            $card->image_path = $request->file('image')->store('tarot-cards', 'public');
        }

        $card->save();
        $this->flushSeoCache();

        return back()->with('success', "Tarot card \"{$card->name}\" saved.");
    }

    public function tarotUpdate(Request $request, SeoTarotCard $card)
    {
        $data = $request->validate([
            'numeral' => 'required|string|max:16',
            'name' => 'required|string|max:120',
            'arcana_type' => 'required|in:major,minor',
            'suit' => 'nullable|string|max:40',
            'icon_class' => 'nullable|string|max:80',
            'keywords' => 'nullable|string|max:255',
            'yes_no' => 'required|in:Yes,No,Maybe',
            'upright_meaning' => 'nullable|string',
            'reversed_meaning' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $card->fill([
            'numeral' => $data['numeral'],
            'name' => $data['name'],
            'arcana_type' => $data['arcana_type'],
            'suit' => $data['suit'] ?? null,
            'icon_class' => $data['icon_class'] ?: 'fa-star',
            'keywords' => $data['keywords'] ?? null,
            'yes_no' => $data['yes_no'],
            'upright_meaning' => $data['upright_meaning'] ?? null,
            'reversed_meaning' => $data['reversed_meaning'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? $card->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('image')) {
            if ($card->image_path && Storage::disk('public')->exists($card->image_path)) {
                Storage::disk('public')->delete($card->image_path);
            }
            $card->image_path = $request->file('image')->store('tarot-cards', 'public');
        }

        $card->save();
        $this->flushSeoCache();

        return back()->with('success', "Tarot card \"{$card->name}\" updated.");
    }

    public function tarotDestroy(SeoTarotCard $card)
    {
        if ($card->image_path && Storage::disk('public')->exists($card->image_path)) {
            Storage::disk('public')->delete($card->image_path);
        }
        $card->delete();
        $this->flushSeoCache();

        return back()->with('success', 'Tarot card deleted.');
    }

    // ─── ZODIAC SIGNS & LUCKY CONFIG ──────────────────────────────

    public function zodiacIndex()
    {
        $signs = SeoZodiacSign::orderBy('sort_order')->get();
        return view('admin.seo.zodiac_signs', compact('signs'));
    }

    public function zodiacUpdate(Request $request, SeoZodiacSign $sign)
    {
        $data = $request->validate([
            'hindi_name' => 'required|string|max:48',
            'date_range' => 'required|string|max:60',
            'element' => 'required|string|max:24',
            'ruling_planet' => 'required|string|max:40',
            'symbol' => 'required|string|max:48',
            'tarot_card' => 'required|string|max:80',
            'lucky_stone' => 'required|string|max:80',
            'swatch_color_1' => 'required|string|max:16',
            'swatch_color_2' => 'required|string|max:16',
            'auspicious_time' => 'required|string|max:60',
            'default_mood' => 'required|string|max:48',
            'default_lucky_number' => 'required|integer|min:1|max:99',
        ]);

        $sign->update($data);
        $this->flushSeoCache();

        return back()->with('success', ucfirst($sign->sign) . ' updated.');
    }

    // ─── PAGE FAQs & NUMEROLOGY 1–9 CARDS ─────────────────────────

    public function blocksIndex()
    {
        $faqs = SeoPageFaq::orderBy('page_key')->orderBy('sort_order')->orderBy('id')->get();
        $numerology = SeoNumerologyCard::orderBy('number')->get();
        return view('admin.seo.blocks', compact('faqs', 'numerology'));
    }

    public function faqStore(Request $request)
    {
        $data = $request->validate([
            'page_key' => 'required|string|max:120',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        SeoPageFaq::create([
            'page_key' => trim(strtolower($data['page_key'])),
            'question' => $data['question'],
            'answer' => $data['answer'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => true,
        ]);
        $this->flushSeoCache();

        return back()->with('success', 'FAQ added.');
    }

    public function faqUpdate(Request $request, SeoPageFaq $faq)
    {
        $data = $request->validate([
            'page_key' => 'required|string|max:120',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $faq->update([
            'page_key' => trim(strtolower($data['page_key'])),
            'question' => $data['question'],
            'answer' => $data['answer'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->flushSeoCache();

        return back()->with('success', 'FAQ updated.');
    }

    public function faqDestroy(SeoPageFaq $faq)
    {
        $faq->delete();
        $this->flushSeoCache();

        return back()->with('success', 'FAQ deleted.');
    }

    public function numerologyUpdate(Request $request, SeoNumerologyCard $card)
    {
        $data = $request->validate([
            'planet' => 'required|string|max:40',
            'theme_title' => 'required|string|max:120',
            'short_card_text' => 'required|string',
            'calculator_description' => 'required|string',
        ]);

        $card->update($data);
        $this->flushSeoCache();

        return back()->with('success', "Numerology Number {$card->number} updated.");
    }
}
