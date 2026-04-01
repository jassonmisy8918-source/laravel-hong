<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expert extends Model
{
    protected $fillable = [
        'name', 'avatar', 'sport_type', 'win_streak',
        'total_hits', 'total_plans', 'hit_rate',
        'expertise', 'predict_type', 'rank', 'is_active',
    ];

    public function plans(): HasMany
    {
        return $this->hasMany(Plan::class);
    }
}
