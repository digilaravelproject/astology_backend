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

        // Align collations so all columns in the FULLTEXT index match utf8mb4_unicode_ci
        DB::statement('ALTER TABLE `blogs`
            MODIFY `title` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
            MODIFY `subtitle` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
            MODIFY `author` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL');

        $exists = DB::select("SHOW INDEX FROM blogs WHERE Key_name = 'blogs_search_ft'");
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

        $exists = DB::select("SHOW INDEX FROM blogs WHERE Key_name = 'blogs_search_ft'");
        if (!empty($exists)) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropFullText('blogs_search_ft');
            });
        }
    }
};
