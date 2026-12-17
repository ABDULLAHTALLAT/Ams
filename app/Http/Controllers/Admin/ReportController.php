<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\GameStat;
use App\Models\Measurement;
use App\Models\Player;
use App\Models\TestResult;
use App\Services\PlayerAnalytics;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * التقارير: قائمة التقارير، تقرير اللاعب القابل للطباعة/PDF، وتصدير CSV لإكسيل.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index', ['players' => Player::orderBy('name')->get()]);
    }

    /** تقرير لاعب كامل (فترة اختيارية from / to) */
    public function player(Request $request, Player $player, PlayerAnalytics $analytics)
    {
        return view('reports.player', self::reportData($request, $player, $analytics) + ['backUrl' => route('admin.reports.index')]);
    }

    /** بيانات التقرير مشتركة بين الأدمن واللاعب */
    public static function reportData(Request $request, Player $player, PlayerAnalytics $analytics): array
    {
        $from = self::date($request->query('from'));
        $to   = self::date($request->query('to'));

        return $analytics->overview($player, $from, $to) + [
            'player' => $player,
            'from'   => $from,
            'to'     => $to,
            'attendanceList' => $player->attendances()
                ->when($from, fn ($q) => $q->where('date', '>=', $from->toDateString()))
                ->when($to, fn ($q) => $q->where('date', '<=', $to->toDateString()))
                ->orderByDesc('date')->limit(30)->get(),
            'evaluations' => $player->evaluations()->orderByDesc('evaluated_at')->limit(3)->get(),
            'measureSeries' => [
                'weight'   => $analytics->measurementSeries($player, 'weight'),
                'body_fat' => $analytics->measurementSeries($player, 'body_fat'),
            ],
        ];
    }

    /** تصدير CSV (UTF-8 مع BOM علشان إكسيل يقرا العربي صح) */
    public function csv(string $type)
    {
        $rows = [];
        switch ($type) {
            case 'players':
                $rows[] = ['الكود', 'الاسم', 'الرياضة', 'المستوى', 'تاريخ الميلاد', 'الحالة', 'الهاتف', 'هاتف ولي الأمر', 'حصص الباقة', 'المتبقي'];
                foreach (Player::orderBy('name')->get() as $p) {
                    $rows[] = [$p->code, $p->name, $p->sport_label, $p->level_label, optional($p->birth_date)->toDateString(), $p->status_label, $p->phone, $p->parent_phone, $p->package_total, $p->package_left];
                }
                break;
            case 'attendance':
                $rows[] = ['التاريخ', 'اللاعب', 'الحالة', 'دخول', 'خروج', 'ملاحظة'];
                foreach (Attendance::with('player')->orderByDesc('date')->get() as $a) {
                    $rows[] = [$a->date->toDateString(), $a->player?->name, $a->status_label, $a->check_in, $a->check_out, $a->note];
                }
                break;
            case 'measurements':
                $rows[] = array_merge(['التاريخ', 'اللاعب'], array_map(fn ($m) => $m[0], array_values(config('ams.measurements'))));
                foreach (Measurement::with('player')->orderByDesc('measured_at')->get() as $m) {
                    $rows[] = array_merge([$m->measured_at->toDateString(), $m->player?->name], array_map(fn ($k) => $m->{$k}, array_keys(config('ams.measurements'))));
                }
                break;
            case 'tests':
                $rows[] = ['التاريخ', 'اللاعب', 'الاختبار', 'النتيجة', 'الوحدة'];
                foreach (TestResult::with('player')->orderByDesc('tested_at')->get() as $t) {
                    $rows[] = [$t->tested_at->toDateString(), $t->player?->name, $t->definition['name'], $t->value, $t->definition['unit']];
                }
                break;
            case 'games':
                $rows[] = ['التاريخ', 'اللاعب', 'البطولة', 'المنافس', 'النتيجة', 'الدقائق', 'التقييم', 'المركز', 'الميدالية', 'المقاييس'];
                foreach (GameStat::with('player')->orderByDesc('played_at')->get() as $g) {
                    $rows[] = [$g->played_at->toDateString(), $g->player?->name, $g->competition, $g->opponent, $g->result_label, $g->minutes, $g->rating, $g->rank, $g->medal_label, json_encode($g->metrics, JSON_UNESCAPED_UNICODE)];
                }
                break;
            default:
                abort(404);
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($rows as $r) { fputcsv($out, $r); }
            fclose($out);
        }, "ams-{$type}-" . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private static function date(?string $d): ?Carbon
    {
        try {
            return $d ? Carbon::parse($d) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
