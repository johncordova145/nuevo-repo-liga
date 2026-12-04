<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Player extends Model
{
    public const POSITIONS = [
        'base'      => 'Base',
        'escolta'   => 'Escolta',
        'alero'     => 'Alero',
        'ala_pivot' => 'Ala-pívot',
        'pivot'     => 'Pívot',
    ];

    protected $fillable = [
        'team_id',
        'first_name',
        'last_name',
        'jersey_number',
        'position',
        'height_cm',
        'birthdate',
        'photo_path',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function matchStats(): HasMany
    {
        return $this->hasMany(PlayerMatchStat::class);
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->first_name} {$this->last_name}"));
    }

    public function positionLabel(): string
    {
        return self::POSITIONS[$this->position] ?? $this->position;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo_path) {
            return null;
        }

        return Storage::url($this->photo_path);
    }
}
