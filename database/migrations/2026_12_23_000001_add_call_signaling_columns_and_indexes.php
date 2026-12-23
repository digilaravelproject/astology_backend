<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('call_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('call_sessions', 'sdp_type')) {
                $table->string('sdp_type', 16)->nullable()->after('provider_sdp');
            }
            if (!Schema::hasColumn('call_sessions', 'sdp_version')) {
                $table->unsignedInteger('sdp_version')->default(0)->after('sdp_type');
            }
        });

        Schema::table('ice_candidates', function (Blueprint $table) {
            $table->index(['call_session_id', 'receiver_id', 'id'], 'ice_candidates_session_receiver_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('ice_candidates', function (Blueprint $table) {
            $table->dropIndex('ice_candidates_session_receiver_id_idx');
        });

        Schema::table('call_sessions', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('call_sessions', 'sdp_version')) {
                $cols[] = 'sdp_version';
            }
            if (Schema::hasColumn('call_sessions', 'sdp_type')) {
                $cols[] = 'sdp_type';
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
