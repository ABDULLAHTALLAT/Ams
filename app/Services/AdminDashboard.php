<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Availability;
use App\Models\GameStat;
use App\Models\Measurement;
use App\Models\Player;
use Carbon\Carbon;

/**
 * بيانات داشبورد الأدمن: مؤشرات، حضور اليوم، تنبيهات، لاعبين متوقعين النهاردة...
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class AdminDashboard
{
    public function __construct(private PlayerAnalytics $analytics) {}

    public function data(): array
    {
        $today = now()->toDateString();
        $players = Player::orderBy('name')->get();
        $active = $players->where('status', '!=', 'paused');

        // حضور اليوم
        $todayRows = Attendance::whereDate('date', $today)->get()->keyBy('player_id');
        $todayCounts = array_fill_keys(array_keys(config('ams.attendance')), 0);
        foreach ($todayRows as $r) {
            $todayCounts[$r->status] = ($todayCounts[$r->status] ?? 0) + 1;
        }

        // آخر 30 يوم لكل اللاعبين (استعلام واحد)
        $recent = Attendance::where('date', '>=', now()->subDays(30)->toDateString())->get()->groupBy('player_id');
        $all30 = $recent->flatten(1);
        $overall = $this->analytics->attendanceFromRows($all30);

        // تنبيهات
        $alerts = [];
        foreach ($players as $p) {
            $rows = ($recent->get($p->id) ?? collect());
            $abs = $this->analytics->trailingAbsences($rows);
            if ($abs >= config('ams.alerts.consecutive_absences')) {
                $alerts[] = ['type' => 'absence', 'player' => $p, 'text' => "غياب متتالي: {$abs} أيام"];
            }
            if ($p->package_total > 0 && $p->package_left <= config('ams.alerts.low_package')) {
                $alerts[] = ['type' => 'package', 'player' => $p, 'text' => "باقي {$p->package_left} حصة في الباقة"];
            }
            if ($p->status === 'injured') {
                $alerts[] = ['type' => 'injury', 'player' => $p, 'text' => 'مصاب - تابع الحالة'];
            }
        }

        // لاعبين متوقعين النهاردة حسب مواعيدهم
        $dow = now()->dayOfWeek;
        $expected = Availability::with('player')->where('weekday', $dow)->orderBy('start_time')->get()
            ->filter(fn ($a) => $a->player && $a->player->status !== 'paused')
            ->map(function ($a) use ($todayRows) {
                $a->today_status = $todayRows->get($a->player_id)?->status;
                return $a;
            });

        // أعياد ميلاد الشهر
        $birthdays = $players->filter(fn ($p) => $p->birth_date && $p->birth_date->month === now()->month)
            ->sortBy(fn ($p) => $p->birth_date->day)->values();

        // نسبة الحضور الأسبوعية لكل اللاعبين (8 أسابيع)
        $start = now()->startOfWeek(Carbon::SATURDAY)->subWeeks(7);
        $rows8 = Attendance::where('date', '>=', $start->toDateString())->get();
        $weekly = [];
        for ($i = 0; $i < 8; $i++) {
            $ws = $start->copy()->addWeeks($i);
            $we = $ws->copy()->addDays(6)->endOfDay();
            $slice = $rows8->filter(fn ($r) => $r->date->between($ws->copy()->startOfDay(), $we));
            $weekly[] = [$ws->format('d/m'), $this->analytics->attendanceFromRows($slice)['rate']];
        }

        // أحدث النشاطات
        $recentMeasurements = Measurement::with('player')->latest('measured_at')->latest('id')->limit(4)->get();
        $recentGames = GameStat::with('player')->latest('played_at')->latest('id')->limit(4)->get();

        // أفضل حضور (30 يوم)
        $leaders = $players->map(function ($p) use ($recent) {
            $s = $this->analytics->attendanceFromRows($recent->get($p->id) ?? collect());
            return ['player' => $p, 'rate' => $s['rate'], 'total' => $s['total']];
        })->filter(fn ($x) => $x['rate'] !== null)->sortByDesc('rate')->take(5)->values();

        return [
            'kpi' => [
                'players'  => $players->count(),
                'active'   => $players->where('status', 'active')->count(),
                'injured'  => $players->where('status', 'injured')->count(),
                'recorded' => $todayRows->count(),
                'pending'  => max(0, $active->count() - $todayRows->count()),
                'rate'     => $overall['rate'],
            ],
            'todayCounts'        => $todayCounts,
            'alerts'             => $alerts,
            'expected'           => $expected,
            'birthdays'          => $birthdays,
            'weekly'             => $weekly,
            'recentMeasurements' => $recentMeasurements,
            'recentGames'        => $recentGames,
            'leaders'            => $leaders,
        ];
    }
}
