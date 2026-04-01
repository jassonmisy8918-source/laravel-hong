<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('avatar')->nullable();
            $table->tinyInteger('sport_type')->default(1)->comment('1=足球, 2=篮球');
            $table->integer('win_streak')->default(0)->comment('连红数');
            $table->integer('total_hits')->default(0)->comment('命中数');
            $table->integer('total_plans')->default(0)->comment('方案总数');
            $table->decimal('hit_rate', 5, 2)->default(0)->comment('命中率%');
            $table->string('expertise')->nullable()->comment('擅长领域，如: 意甲 67%, 西甲 75%');
            $table->string('predict_type')->nullable()->comment('预测类型: 让球/大小/胜平负');
            $table->integer('rank')->default(0)->comment('排行榜排序权重');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experts');
    }
};
