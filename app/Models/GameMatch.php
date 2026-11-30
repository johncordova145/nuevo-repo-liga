<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameMatch extends Model
{
    public const SCHEDULED = 'scheduled';
    public const LIVE = 'live';
    public const FINISHED = 'finished';

    public const STATUSES = [
        self::SCHEDULED => 'Programado',
        self::LIVE => 'En vivo',
        self::FINISHED => 'Final',
    ];

    protected $table = 'game_matches';

    protected $fillable = [
        'home_team_id', 'away_team_id', 'played_at', 'stage',
        'venue', 'status', 'home_score', 'away_score', 'notes',
    ];

    protected $casts = ['played_at' => 'datetime'];

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function playerStats(): HasMany
    {
        return $this->hasMany(PlayerMatchStat::class, 'game_match_id');
    }

    public function scopeFinished(Builder $q): Builder
    {
        return $q->where('status', self::FINISHED);
    }

    public function scopeLive(Builder $q): Builder
    {
        return $q->where('status', self::LIVE);
    }

    public function scopeScheduled(Builder $q): Builder
    {
        return $q->where('status', self::SCHEDULED);
    }

    public function scopeOnDate(Builder $q, $date): Builder
    {
        return $q->whereDate('played_at', $date);
    }

    public function isFinished(): bool
    {
        return $this->status === self::FINISHED;
    }

    public function isLive(): bool
    {
        return $this->status === self::LIVE;
    }

    public function hasScore(): bool
    {
        return $this->status !== self::SCHEDULED
            && $this->home_score !== null
            && $this->away_score !== null;
    }

    public function winnerSide(): ?string
    {
        if (! $this->isFinished() || ! $this->hasScore()) {
            return null;
        }

        return $this->home_score > $this->away_score ? 'home' : 'away';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
