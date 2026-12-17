<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Availability;
use App\Models\Player;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * الحضور والغياب اليومي: كشف اليوم، الكشف الشهري، وتسجيل لاعب واحد.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class AttendanceController extends Controller
{
    /** كشف اليوم: كل اللاعبين في جدول واحد وتسجّل حضورهم بضغطة */
    public function index(Request $request)
    {
        $date = $this->parseDate($request->query('date'));
        $players = Player::where('status', '!=', 'paused')->orderBy('name')->get();
        $records = Attendance::whereDate('date', $date)->get()->keyBy('player_id');

        // مواعيد اللاعبين في اليوم ده (اللي حددوها بنفسهم)
        $avail = Availability::where('weekday', $date->dayOfWeek)->get()->keyBy('player_id');

        // ترتيب: اللي ليهم موعد النهاردة الأول حسب الساعة
        $players = $players->sortBy(fn ($p) => ($avail->has($p->id) ? '0' . $avail[$p->id]->start_time : '1' . $p->name))->values();

        return view('admin.attendance.index', compact('date', 'players', 'records', 'avail'));
    }

    /** حفظ كشف اليوم كله */
    public function store(Request $request)
    {
        $request->validate([
            'date'              => ['required', 'date'],
            'rows'              => ['array'],
            'rows.*.status'     => ['nullable', Rule::in(array_keys(config('ams.attendance')))],
            'rows.*.check_in'   => ['nullable', 'date_format:H:i'],
            'rows.*.check_out'  => ['nullable', 'date_format:H:i'],
            'rows.*.note'       => ['nullable', 'string', 'max:200'],
        ]);

        $date = $this->parseDate($request->input('date'))->toDateString();
        $valid = Player::pluck('id')->all();
        $saved = 0;

        foreach ((array) $request->input('rows', []) as $playerId => $row) {
            if (!in_array((int) $playerId, $valid, true)) {
                continue;
            }
            $status = $row['status'] ?? null;

            if (!$status) {
                // لو الحالة اتشالت يتم حذف السجل القديم
                Attendance::where('player_id', $playerId)->whereDate('date', $date)->delete();
                continue;
            }
            Attendance::updateOrCreate(
                ['player_id' => $playerId, 'date' => $date],
                [
                    'status'    => $status,
                    'check_in'  => $row['check_in'] ?? null ?: null,
                    'check_out' => $row['check_out'] ?? null ?: null,
                    'note'      => $row['note'] ?? null ?: null,
                ]
            );
            $saved++;
        }

        return redirect()->route('admin.attendance.index', ['date' => $date])
            ->with('ok', "تم حفظ حضور {$saved} لاعب بتاريخ {$date}.");
    }

    /** الكشف الشهري: مصفوفة لاعبين × أيام */
    public function month(Request $request)
    {
        $m = $request->query('month', now()->format('Y-m'));
        try {
            $start = Carbon::createFromFormat('Y-m-d', $m . '-01')->startOfDay();
        } catch (\Throwable $e) {
            $start = now()->startOfMonth();
        }
        $end = $start->copy()->endOfMonth();

        $players = Player::orderBy('name')->get();
        $rows = Attendance::whereBetween('date', [$start->toDateString(), $end->toDateString()])->get()
            ->groupBy('player_id')->map(fn ($g) => $g->keyBy(fn ($r) => $r->date->day));

        return view('admin.attendance.month', [
            'start' => $start, 'days' => $start->daysInMonth, 'players' => $players, 'rows' => $rows,
            'prev' => $start->copy()->subMonth()->format('Y-m'), 'next' => $start->copy()->addMonth()->format('Y-m'),
        ]);
    }

    /** تسجيل أو تعديل حضور لاعب واحد (من داشبورد اللاعب) */
    public function storeOne(Request $request, Player $player)
    {
        $data = $request->validate([
            'date'      => ['required', 'date'],
            'status'    => ['required', Rule::in(array_keys(config('ams.attendance')))],
            'check_in'  => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'note'      => ['nullable', 'string', 'max:200'],
        ]);

        Attendance::updateOrCreate(
            ['player_id' => $player->id, 'date' => $data['date']],
            ['status' => $data['status'], 'check_in' => $data['check_in'] ?? null, 'check_out' => $data['check_out'] ?? null, 'note' => $data['note'] ?? null]
        );

        return redirect()->route('admin.players.show', [$player, 'tab' => 'attendance'])->with('ok', 'تم تسجيل الحضور.');
    }

    public function destroy(Attendance $attendance)
    {
        $player = $attendance->player;
        $attendance->delete();

        return redirect()->route('admin.players.show', [$player, 'tab' => 'attendance'])->with('ok', 'تم حذف السجل.');
    }

    private function parseDate(?string $d): Carbon
    {
        try {
            return $d ? Carbon::parse($d)->startOfDay() : now()->startOfDay();
        } catch (\Throwable $e) {
            return now()->startOfDay();
        }
    }
}
