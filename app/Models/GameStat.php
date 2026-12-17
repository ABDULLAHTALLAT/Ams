<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * أرقام اللاعب في مباراة / بطولة.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class GameStat extends Model
{
    protected $fillable = [
        'player_id', 'played_at', 'competition', 'opponent', 'result', 'score',
        'minutes', 'rating', 'rank', 'medal', 'metrics', 'notes',
    ];

    protected $casts = [
        'played_at' => 'date',
        'metrics'   => 'array',
        'rating'    => 'float',
    ];

    public function player() { return $this->belongsTo(Player::class); }

    public function getResultLabelAttribute(): ?string
    {
        return $this->result ? config("ams.results.{$this->result}") : null;
    }

    public function getMedalLabelAttribute(): ?string
    {
        return $this->medal ? config("ams.medals.{$this->medal}") : null;
    }
}
