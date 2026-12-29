<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Allow the same phone/email to exist once per user_type (e.g. one 'user'
     * account and one 'astrologer' account), while preventing duplicates within
     * the same role at the database level.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasIndex('users', 'users_email_unique')) {
                $table->dropUnique('users_email_unique');
            }

            if (Schema::hasColumns('users', ['phone', 'user_type']) && !Schema::hasIndex('users', 'users_phone_user_type_unique')) {
                $table->unique(['phone', 'user_type'], 'users_phone_user_type_unique');
            }

            if (Schema::hasIndex('users', 'users_phone_user_type_index')) {
                $table->dropIndex('users_phone_user_type_index');
            }

            if (Schema::hasColumns('users', ['email', 'user_type']) && !Schema::hasIndex('users', 'users_email_user_type_unique')) {
                $table->unique(['email', 'user_type'], 'users_email_user_type_unique');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * Note: Rolling back restores the global unique index on `email`, which
     * will fail if any email is already shared across 'user' and 'astrologer' rows.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumns('users', ['phone', 'user_type']) && !Schema::hasIndex('users', 'users_phone_user_type_index')) {
                $table->index(['phone', 'user_type'], 'users_phone_user_type_index');
            }

            if (Schema::hasIndex('users', 'users_phone_user_type_unique')) {
                $table->dropUnique('users_phone_user_type_unique');
            }

            if (Schema::hasIndex('users', 'users_email_user_type_unique')) {
                $table->dropUnique('users_email_user_type_unique');
            }

            if (Schema::hasColumn('users', 'email') && !Schema::hasIndex('users', 'users_email_unique')) {
                $table->unique('email', 'users_email_unique');
            }
        });
    }
};
