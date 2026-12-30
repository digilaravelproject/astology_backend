<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        $exists = DB::select("SHOW INDEX FROM blogs WHERE Key_name IN ('blogs_search_ft', 'blogs_fulltext_search')");
        if (empty($exists)) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->fullText(['title', 'subtitle', 'content'], 'blogs_search_ft');
            });
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        $exists = DB::select("SHOW INDEX FROM blogs WHERE Key_name = 'blogs_fulltext_search'");
        if (!empty($exists)) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropFullText('blogs_fulltext_search');
            });
        }
    }
};
