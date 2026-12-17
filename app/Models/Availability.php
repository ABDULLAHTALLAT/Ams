<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * موعد تواجد اللاعب في يوم من أيام الأسبوع (بيحدده اللاعب بنفسه).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class Availability extends Model
{
    protected $fillable = ['player_id', 'weekday', 'start_time', 'end_time', 'note'];

    public function player() { return $this->belongsTo(Player::class); }

    public function getWeekdayLabelAttribute(): string
    {
        return config("ams.weekdays.{$this->weekday}", '');
    }

    /** وقت بصيغة HH:MM بدل HH:MM:SS */
    public function getStartShortAttribute(): string
    {
        return substr((string) $this->start_time, 0, 5);
    }

    public function getEndShortAttribute(): string
    {
        return substr((string) $this->end_time, 0, 5);
    }
}
