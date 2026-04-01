<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->datetime('match_time')->nullable()->after('match_name')->comment('比赛时间');
            $table->text('content')->nullable()->after('away_team')->comment('方案内容');
            $table->string('handicap', 50)->nullable()->after('predict_type')->comment('盘口，如 2/2.5球');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['match_time', 'content', 'handicap']);
        });
    }
};
