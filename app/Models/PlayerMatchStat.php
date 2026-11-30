<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerMatchStat extends Model
{
    protected $table = 'player_match_stats';

    protected $fillable = [
        'game_match_id',
        'player_id',
        'team_id',
        'points',
        'rebounds',
        'assists',
        'fouls',
    ];

    protected $casts = [
        'points' => 'integer',
        'rebounds' => 'integer',
        'assists' => 'integer',
        'fouls' => 'integer',
    ];

    public function gameMatch(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class, 'game_match_id');
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
