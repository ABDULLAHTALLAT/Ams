<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * سجل حضور/غياب يومي للاعب.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class Attendance extends Model
{
    protected $fillable = ['player_id', 'date', 'status', 'check_in', 'check_out', 'note'];

    protected $casts = ['date' => 'date'];

    public function player() { return $this->belongsTo(Player::class); }

    public function getStatusLabelAttribute(): string
    {
        return config("ams.attendance.{$this->status}.label", $this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return config("ams.attendance.{$this->status}.color", '#94A3B8');
    }

    /** مدة التواجد بالدقائق (لو فيه دخول وخروج) */
    public function getMinutesAttribute(): int
    {
        if (!$this->check_in || !$this->check_out) {
            return 0;
        }
        $in  = strtotime($this->check_in);
        $out = strtotime($this->check_out);
        return $out > $in ? (int) (($out - $in) / 60) : 0;
    }
}
