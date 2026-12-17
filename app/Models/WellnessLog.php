<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * سجل الجاهزية اليومي (نوم / إرهاق / ألم عضلي / مزاج).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class WellnessLog extends Model
{
    protected $fillable = ['player_id', 'date', 'sleep_hours', 'sleep_quality', 'soreness', 'fatigue', 'mood', 'rpe', 'note'];

    protected $casts = ['date' => 'date', 'sleep_hours' => 'float'];

    public function player() { return $this->belongsTo(Player::class); }

    /**
     * درجة الجاهزية من 0 إلى 100.
     * بنقلب الإرهاق والألم (كل ما قلّ كان أحسن) ونجمع مع جودة النوم والمزاج.
     */
    public function getReadinessAttribute(): ?int
    {
        $parts = [];
        if ($this->sleep_quality) { $parts[] = $this->sleep_quality; }
        if ($this->mood)          { $parts[] = $this->mood; }
        if ($this->soreness)      { $parts[] = 6 - $this->soreness; }
        if ($this->fatigue)       { $parts[] = 6 - $this->fatigue; }
        if (!$parts) {
            return null;
        }
        $avg = array_sum($parts) / count($parts);          // 1..5
        return (int) round((($avg - 1) / 4) * 100);
    }
}
