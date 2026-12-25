# Surya Path Kundli — Project Design & Task Context

## Design Context

### Users
- Indian & diaspora users (mobile-first and desktop) seeking authentic Vedic astrology guidance: Daily/Weekly/Monthly/Yearly Horoscopes, Free Janam Kundli, Kundli Matching (36 Gunas), Compatibility, Tarot readings, Numerology 2027, Panchang, and live Chat/Call consultations with verified astrologers.
- Admins managing 100% of SEO pages, dropdown menus, 301 redirects, Panchang cities, Tarot cards (with direct image upload), Zodiac & Lucky configurations, Page FAQs, and Numerology 1–9 cards from `/admin/seo`.

### Brand Personality
- **Authentic · Trustworthy · Warm**
- Voice: Clear, calm, non-fear-based Vedic guidance in English / Hinglish (never Devanagari in developer replies; multilingual Devanagari/Marathi/Kannada supported on the public site).
- Emotional goals: Clarity, spiritual reassurance, credibility, and effortless action without clutter or fake urgency.

### Aesthetic Direction
- **Palette:** Royal Maroon (`#8B0D31` / `bg-surya-red`), Antique Gold (`#C99A5B` / `#D1A167` / `bg-surya-gold`), Warm Ivory/Blush surfaces in light mode, Deep Plum/Obsidian (`#1E0C15` / `#25101A`) in dark mode, Emerald accents (`#10B981`) strictly for live/online consultation actions (`Chat`/`Call`).
- **Typography:** `Raleway` (headings & editorial body), `Poppins` (`type-numeric` for dates, scores, rates, percentages), `Tiro Devanagari Hindi` (Devanagari script).
- **Theme:** Full Light + Dark mode parity using Tailwind `dark:` utilities across every public component.
- **Anti-references:** No native browser `<select>` arrows, no number-input `▲▼` spinner arrows, no generic placeholder copy, no FontAwesome Pro-only icons (use free FA 6.4 icons only), no unbalanced card heights or false-affordance pill borders on static metadata.

### Design Principles
1. **Admin-First Dynamic Content:** Never hardcode editable editorial guides, FAQs, Tarot cards, Zodiac lucky attributes, or Numerology cards — load from `seo_*` DB tables with graceful safe fallbacks.
2. **Equal Visual Rhythm & Alignment:** Keep sibling cards aligned (`line-clamp`, `min-h`, equal heights on inputs/buttons), compact hero banners, and zero overflowing horizontal layouts on mobile/desktop.
3. **Clear Interactive Affordance:** Use pills/buttons only for interactive actions; render static metadata (Mood, Lucky #, Color) as clean inline text pairs.
4. **Custom Form Controls Everywhere:** Styled `<select>` dropdowns, hidden number spinners, custom Flatpickr calendars, and custom 3-column AM/PM time pickers instead of raw browser inputs.
5. **Safe Production Parity:** Every change must pass `php artisan view:cache` and `tests/Feature/SeoCmsSystemTest.php`, avoid `php artisan route:cache`, and preserve `/api/*`, LiveKit, Reverb, and Coturn.
