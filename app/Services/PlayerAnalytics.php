<?php

namespace App\Services;

use App\Models\Player;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * ============================================================
 *  محرك التحليلات: كل حسابات داشبورد اللاعب والتقرير هنا.
 *  (نسب الحضور، مقارنة آخر قياسين، تطور الاختبارات، إجمالي أرقام اللعبة...)
 * ============================================================
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class PlayerAnalytics
{
    // ------------------------------------------------------------------
    //  الحضور
    // ------------------------------------------------------------------

    /**
     * إحصائيات الحضور لفترة.
     * نسبة الحضور = (حاضر + متأخر) ÷ (حاضر + متأخر + غائب)
     * الغياب بعذر والإصابة بيتم استبعادهم من النسبة (مش في صالح ولا ضد اللاعب).
     */
    public function attendance(Player $p, ?Carbon $from = null, ?Carbon $to = null): array
    {
        $q = $p->attendances();
        if ($from) { $q->where('date', '>=', $from->toDateString()); }
        if ($to)   { $q->where('date', '<=', $to->toDateString()); }
        $rows = $q->orderBy('date')->get();

        return $this->attendanceFromRows($rows);
    }

    /** نفس الحساب لكن من مجموعة سجلات جاهزة (لتفادي استعلامات كتير) */
    public function attendanceFromRows(Collection $rows): array
    {
        $counts = array_fill_keys(array_keys(config('ams.attendance')), 0);
        foreach ($rows as $r) {
            if (isset($counts[$r->status])) {
                $counts[$r->status]++;
            }
        }
        $counted = $counts['P'] + $counts['L'] + $counts['A'];

        return [
            'counts'   => $counts,
            'total'    => $rows->count(),
            'rate'     => $counted ? round(($counts['P'] + $counts['L']) / $counted * 100) : null,
            'minutes'  => (int) $rows->sum(fn ($r) => $r->minutes),
            'absences' => $this->trailingAbsences($rows),
        ];
    }

    /** عدد أيام الغياب المتتالية في آخر السجل (الغياب بعذر/إصابة بيعدّي من غير ما يقطع) */
    public function trailingAbsences(Collection $rows): int
    {
        $n = 0;
        foreach ($rows->sortByDesc('date')->values() as $r) {
            if ($r->status === 'A') { $n++; continue; }
            if (in_array($r->status, ['E', 'I'], true)) { continue; }
            break;
        }
        return $n;
    }

    /** نسبة الحضور الأسبوعية لآخر N أسابيع (للرسم البياني) */
    public function weeklyRates(Player $p, int $weeks = 8): array
    {
        $start = now()->startOfWeek(Carbon::SATURDAY)->subWeeks($weeks - 1);
        $rows = $p->attendances()->where('date', '>=', $start->toDateString())->get();

        $out = [];
        for ($i = 0; $i < $weeks; $i++) {
            $ws = $start->copy()->addWeeks($i);
            $we = $ws->copy()->addDays(6);
            $slice = $rows->filter(fn ($r) => $r->date->between($ws->copy()->startOfDay(), $we->copy()->endOfDay()));
            $stats = $this->attendanceFromRows($slice);
            $out[] = [$ws->format('d/m'), $stats['rate']];
        }
        return $out;
    }

    // ------------------------------------------------------------------
    //  القياسات الجسمية: آخر قياسين + الفرق
    // ------------------------------------------------------------------

    /**
     * @return array{current:mixed, previous:mixed, rows:array, days_between:?int}
     */
    public function latestMeasurements(Player $p): array
    {
        $two = $p->measurements()->orderByDesc('measured_at')->limit(2)->get();
        $cur = $two->get(0);
        $prev = $two->get(1);

        $rows = [];
        foreach (config('ams.measurements') as $key => [$label, $unit, $dir]) {
            $c = $cur?->{$key};
            $o = $prev?->{$key};
            if ($c === null && $o === null) {
                continue;
            }
            $rows[] = $this->deltaRow($key, $label, $unit, $dir, $c, $o);
        }
        // BMI محسوب
        if ($cur && $cur->bmi) {
            $rows[] = $this->deltaRow('bmi', 'مؤشر كتلة الجسم BMI', '', 0, $cur->bmi, $prev?->bmi);
        }

        return [
            'current'      => $cur,
            'previous'     => $prev,
            'rows'         => $rows,
            'days_between' => ($cur && $prev) ? (int) $prev->measured_at->diffInDays($cur->measured_at) : null,
        ];
    }

    private function deltaRow(string $key, string $label, string $unit, int $dir, $cur, $prev): array
    {
        $delta = ($cur !== null && $prev !== null) ? round((float) $cur - (float) $prev, 1) : null;
        $good = null;
        if ($delta !== null && $delta != 0 && $dir !== 0) {
            $good = ($delta * $dir) > 0;
        }
        return compact('key', 'label', 'unit', 'cur', 'prev', 'delta', 'good');
    }

    /** سلسلة قياس معين عبر الزمن للرسم البياني */
    public function measurementSeries(Player $p, string $key): array
    {
        return $p->measurements()->whereNotNull($key)->orderBy('measured_at')->get()
            ->map(fn ($m) => [$m->measured_at->format('d/m/y'), (float) $m->{$key}])->all();
    }

    // ------------------------------------------------------------------
    //  الاختبارات البدنية: تطور كل اختبار
    // ------------------------------------------------------------------

    /** @return array<string,array> مفتاح الاختبار => بيانات التطور */
    public function testProgress(Player $p): array
    {
        $all = $p->testResults()->orderBy('tested_at')->orderBy('id')->get()->groupBy('test_key');
        $out = [];

        foreach (config('ams.tests') as $key => $def) {
            $list = $all->get($key);
            if (!$list || $list->isEmpty()) {
                continue;
            }
            $first  = (float) $list->first()->value;
            $latest = (float) $list->last()->value;
            $prev   = $list->count() > 1 ? (float) $list[$list->count() - 2]->value : null;

            $changePct = ($list->count() > 1 && $first != 0.0) ? round(($latest - $first) / abs($first) * 100, 1) : null;
            $improved = null;
            if ($changePct !== null && $latest != $first && $def['dir'] !== 0) {
                $improved = (($latest - $first) * $def['dir']) > 0;
            }

            $out[$key] = $def + [
                'key'        => $key,
                'first'      => $first,
                'prev'       => $prev,
                'latest'     => $latest,
                'latest_at'  => $list->last()->tested_at,
                'count'      => $list->count(),
                'change_pct' => $changePct,
                'improved'   => $improved,
                'history'    => $list->map(fn ($r) => [$r->tested_at->format('d/m/y'), (float) $r->value])->all(),
            ];
        }
        return $out;
    }

    // ------------------------------------------------------------------
    //  أرقام اللعبة
    // ------------------------------------------------------------------

    /** ملخص المباريات: عددها، نتائج، إجماليات المقاييس الخاصة بالرياضة، متوسط التقييم، الميداليات */
    public function gameSummary(Player $p, ?Carbon $from = null, ?Carbon $to = null): array
    {
        $q = $p->gameStats();
        if ($from) { $q->where('played_at', '>=', $from->toDateString()); }
        if ($to)   { $q->where('played_at', '<=', $to->toDateString()); }
        $games = $q->orderByDesc('played_at')->get();

        $defs = config("ams.sports.{$p->sport}.metrics", []);
        $totals = [];
        foreach ($defs as $key => [$label, $agg]) {
            $vals = $games->map(fn ($g) => $g->metrics[$key] ?? null)->filter(fn ($v) => $v !== null && $v !== '')->map('floatval');
            if ($vals->isEmpty()) {
                continue;
            }
            $value = match ($agg) {
                'sum' => $vals->sum(),
                'avg' => round($vals->avg(), 2),
                'max' => $vals->max(),
                'min' => $vals->min(),
                default => $vals->sum(),
            };
            $perGame = ($agg === 'sum' && $games->count()) ? round($vals->sum() / $games->count(), 2) : null;
            $totals[$key] = compact('label', 'agg', 'value', 'perGame');
        }

        $rated = $games->whereNotNull('rating');

        return [
            'games'    => $games,
            'count'    => $games->count(),
            'wins'     => $games->where('result', 'win')->count(),
            'draws'    => $games->where('result', 'draw')->count(),
            'losses'   => $games->where('result', 'loss')->count(),
            'minutes'  => (int) $games->sum('minutes'),
            'rating'   => $rated->isNotEmpty() ? round($rated->avg('rating'), 1) : null,
            'medals'   => [
                'gold'   => $games->where('medal', 'gold')->count(),
                'silver' => $games->where('medal', 'silver')->count(),
                'bronze' => $games->where('medal', 'bronze')->count(),
            ],
            'totals'   => $totals,
            'rating_series' => $games->whereNotNull('rating')->sortBy('played_at')
                ->map(fn ($g) => [$g->played_at->format('d/m'), (float) $g->rating])->values()->all(),
        ];
    }

    // ------------------------------------------------------------------
    //  الجاهزية اليومية
    // ------------------------------------------------------------------

    public function wellness(Player $p, int $days = 14): array
    {
        $logs = $p->wellnessLogs()->where('date', '>=', now()->subDays($days)->toDateString())->orderBy('date')->get();
        $avg = fn (string $f) => ($v = $logs->whereNotNull($f))->isNotEmpty() ? round($v->avg($f), 1) : null;

        return [
            'logs'      => $logs,
            'readiness' => ($r = $logs->map->readiness->filter(fn ($x) => $x !== null))->isNotEmpty() ? (int) round($r->avg()) : null,
            'sleep'     => $avg('sleep_hours'),
            'soreness'  => $avg('soreness'),
            'fatigue'   => $avg('fatigue'),
            'mood'      => $avg('mood'),
            'series'    => $logs->filter(fn ($l) => $l->readiness !== null)->map(fn ($l) => [$l->date->format('d/m'), $l->readiness])->values()->all(),
        ];
    }

    // ------------------------------------------------------------------
    //  حزمة كاملة للداشبورد / التقرير
    // ------------------------------------------------------------------

    public function overview(Player $p, ?Carbon $from = null, ?Carbon $to = null): array
    {
        return [
            'attendance'    => $this->attendance($p, $from, $to),
            'weekly'        => $this->weeklyRates($p, 8),
            'measurements'  => $this->latestMeasurements($p),
            'tests'         => $this->testProgress($p),
            'games'         => $this->gameSummary($p, $from, $to),
            'wellness'      => $this->wellness($p),
            'evaluation'    => $p->evaluations()->orderByDesc('evaluated_at')->first(),
            'availability'  => $p->availabilities()->orderBy('weekday')->get()
                                ->sortBy(fn ($a) => array_search($a->weekday, config('ams.week_order')))->values(),
        ];
    }
}
