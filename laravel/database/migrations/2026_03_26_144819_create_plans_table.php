<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('sport_type')->default(1)->comment('1=足球, 2=篮球');
            $table->string('title');
            $table->string('match_name')->nullable()->comment('赛事名称');
            $table->string('home_team');
            $table->string('away_team');
            $table->string('predict_type')->nullable()->comment('让球/大小/胜平负');
            $table->tinyInteger('status')->default(0)->comment('0=未开始, 1=已红, 2=未红');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
