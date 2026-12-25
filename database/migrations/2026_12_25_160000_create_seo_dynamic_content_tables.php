<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('seo_tarot_cards')) {
            Schema::create('seo_tarot_cards', function (Blueprint $table) {
                $table->id();
                $table->string('numeral', 16)->default('0');
                $table->string('name', 120);
                $table->string('slug', 140)->unique();
                $table->enum('arcana_type', ['major', 'minor'])->default('major');
                $table->string('suit', 40)->nullable();
                $table->string('image_path')->nullable();
                $table->string('icon_class', 80)->default('fa-star');
                $table->string('keywords')->nullable();
                $table->string('yes_no', 16)->default('Yes');
                $table->text('upright_meaning')->nullable();
                $table->text('reversed_meaning')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('seo_zodiac_signs')) {
            Schema::create('seo_zodiac_signs', function (Blueprint $table) {
                $table->id();
                $table->string('sign', 32)->unique();
                $table->string('hindi_name', 48);
                $table->string('date_range', 60);
                $table->string('glyph', 12)->default('✦');
                $table->string('element', 24)->default('Fire');
                $table->string('ruling_planet', 40)->default('Mars');
                $table->string('symbol', 48)->default('Ram');
                $table->string('tarot_card', 80)->default('The Emperor');
                $table->string('lucky_stone', 80)->default('Red Coral');
                $table->string('swatch_color_1', 16)->default('#E11D48');
                $table->string('swatch_color_2', 16)->default('#7C3AED');
                $table->string('auspicious_time', 60)->default('11:00 AM – 12:00 PM');
                $table->string('default_mood', 48)->default('Confident');
                $table->unsignedTinyInteger('default_lucky_number')->default(7);
                $table->string('badge_classes', 180)->default('bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300');
                $table->unsignedTinyInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('seo_page_faqs')) {
            Schema::create('seo_page_faqs', function (Blueprint $table) {
                $table->id();
                $table->string('page_key', 120)->index();
                $table->string('question', 255);
                $table->text('answer');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('seo_numerology_cards')) {
            Schema::create('seo_numerology_cards', function (Blueprint $table) {
                $table->id();
                $table->unsignedTinyInteger('number')->unique();
                $table->string('planet', 40);
                $table->string('theme_title', 120);
                $table->text('short_card_text');
                $table->text('calculator_description');
                $table->string('badge_classes', 180)->default('bg-amber-50 dark:bg-amber-950/30 border-amber-200/70');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_tarot_cards');
        Schema::dropIfExists('seo_zodiac_signs');
        Schema::dropIfExists('seo_page_faqs');
        Schema::dropIfExists('seo_numerology_cards');
    }
};
