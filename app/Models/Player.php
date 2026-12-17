<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * اللاعب: كل بياناته الأساسية + العلاقات (حضور، قياسات، اختبارات، مباريات...).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class Player extends Model
{
    protected $fillable = [
        'user_id', 'code', 'name', 'name_en', 'sport', 'position', 'level', 'gender',
        'birth_date', 'training_type', 'phone', 'parent_phone', 'jersey_number',
        'dominant_side', 'photo', 'status', 'medical_notes', 'goals',
        'package_total', 'package_start', 'joined_at',
    ];

    protected $casts = [
        'birth_date'    => 'date',
        'package_start' => 'date',
        'joined_at'     => 'date',
    ];

    // ---------------- العلاقات ----------------
    public function user()         { return $this->belongsTo(User::class); }
    public function attendances()  { return $this->hasMany(Attendance::class); }
    public function availabilities() { return $this->hasMany(Availability::class); }
    public function measurements() { return $this->hasMany(Measurement::class); }
    public function testResults()  { return $this->hasMany(TestResult::class); }
    public function gameStats()    { return $this->hasMany(GameStat::class); }
    public function evaluations()  { return $this->hasMany(Evaluation::class); }
    public function wellnessLogs() { return $this->hasMany(WellnessLog::class); }

    // ---------------- خصائص محسوبة ----------------

    /** العمر بالسنين */
    public function getAgeAttribute(): ?int
    {
        return $this->birth_date ? (int) $this->birth_date->diffInYears(now()) : null;
    }

    public function getSportLabelAttribute(): string
    {
        return config("ams.sports.{$this->sport}.label", $this->sport);
    }

    public function getSportColorAttribute(): string
    {
        return config("ams.sports.{$this->sport}.color", '#10B981');
    }

    public function getLevelLabelAttribute(): string
    {
        return config("ams.levels.{$this->level}", $this->level);
    }

    public function getTrainingLabelAttribute(): string
    {
        return config("ams.training_types.{$this->training_type}", $this->training_type);
    }

    public function getStatusLabelAttribute(): string
    {
        return config("ams.player_status.{$this->status}.0", $this->status);
    }

    public function getStatusClassAttribute(): string
    {
        return config("ams.player_status.{$this->status}.1", '');
    }

    /** أول حرفين من الاسم للصورة الرمزية */
    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name));
        $a = mb_substr($parts[0] ?? '', 0, 1);
        $b = mb_substr($parts[1] ?? '', 0, 1);
        return $a . $b;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    /** عدد الحصص المستخدمة من الباقة = أيام الحضور/التأخير من تاريخ بداية الباقة */
    public function getPackageUsedAttribute(): int
    {
        $q = $this->attendances()->whereIn('status', ['P', 'L']);
        if ($this->package_start) {
            $q->where('date', '>=', $this->package_start);
        }
        return $q->count();
    }

    public function getPackageLeftAttribute(): int
    {
        return max(0, $this->package_total - $this->package_used);
    }

    // ---------------- Scopes ----------------
    public function scopeSearch($q, ?string $term)
    {
        if (!$term) {
            return $q;
        }
        return $q->where(function ($w) use ($term) {
            $w->where('name', 'like', "%{$term}%")
              ->orWhere('name_en', 'like', "%{$term}%")
              ->orWhere('code', 'like', "%{$term}%");
        });
    }

    /** توليد كود لاعب تالي مثل P-0007 */
    public static function nextCode(): string
    {
        $n = (int) static::max('id') + 1;
        do {
            $code = 'P-' . str_pad((string) $n++, 4, '0', STR_PAD_LEFT);
        } while (static::where('code', $code)->exists());
        return $code;
    }
}
