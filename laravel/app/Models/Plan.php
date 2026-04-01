<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Plan extends Model
{
    protected $fillable = [
        'expert_id', 'sport_type', 'title',
        'match_name', 'match_time', 'home_team', 'home_logo', 'away_team', 'away_logo',
        'content', 'predict_type', 'handicap', 'status', 'is_active',
    ];

    protected $casts = [
        'match_time' => 'datetime',
    ];

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }
}
