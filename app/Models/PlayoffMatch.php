<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayoffMatch extends Model
{
    use HasFactory;

    public const ROUNDS = [
        'semifinal'   => 'Semifinal',
        'third_place' => 'Tercer Puesto',
        'final'       => 'Gran Final (Clasificación Macrorregional)',
    ];

    protected $fillable = [
        'round',
        'bracket_position',
        'home_seed',
        'away_seed',
        'home_team_id',
        'away_team_id',
        'home_score',
        'away_score',
        'winner_team_id',
        'played_at',
        'venue',
        'notes',
        'status',
    ];

    protected $casts = [
        'played_at' => 'datetime',
    ];

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function winnerTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function getRoundLabelAttribute(): string
    {
        return self::ROUNDS[$this->round] ?? $this->round;
    }
}
