<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * قياسات جسمية للاعب في تاريخ معين.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class Measurement extends Model
{
    protected $fillable = [
        'player_id', 'measured_at', 'height', 'weight', 'body_fat', 'muscle_mass',
        'chest', 'waist', 'hips', 'arm', 'thigh', 'resting_hr', 'note',
    ];

    protected $casts = [
        'measured_at' => 'date',
        'height' => 'float', 'weight' => 'float', 'body_fat' => 'float',
        'muscle_mass' => 'float', 'chest' => 'float', 'waist' => 'float',
        'hips' => 'float', 'arm' => 'float', 'thigh' => 'float',
    ];

    public function player() { return $this->belongsTo(Player::class); }

    /** مؤشر كتلة الجسم BMI = الوزن ÷ (الطول بالمتر)² */
    public function getBmiAttribute(): ?float
    {
        if (!$this->height || !$this->weight) {
            return null;
        }
        $m = $this->height / 100;
        return round($this->weight / ($m * $m), 1);
    }
}
