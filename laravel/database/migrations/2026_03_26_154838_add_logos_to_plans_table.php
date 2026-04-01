<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->string('home_logo')->nullable()->after('home_team')->comment('主队国旗/队标');
            $table->string('away_logo')->nullable()->after('away_team')->comment('客队国旗/队标');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['home_logo', 'away_logo']);
        });
    }
};
