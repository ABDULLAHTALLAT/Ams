<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Models\WellnessLog;
use App\Services\PlayerAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * بوابة اللاعب: داشبورد اللاعب لنفسه (قراءة فقط) + تحديد مواعيده + الجاهزية اليومية.
 * بيانات اللاعب (قياسات / اختبارات / أرقام) الأدمن هو اللي بيضيفها.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class PortalController extends Controller
{
    public function dashboard(Request $request, PlayerAnalytics $analytics)
    {
        $player = $request->user()->player;
        $data = $analytics->overview($player);

        return view('player.dashboard', $data + [
            'player'      => $player,
            'todayLog'    => $player->wellnessLogs()->whereDate('date', now()->toDateString())->first(),
            'todayAtt'    => $player->attendances()->whereDate('date', now()->toDateString())->first(),
            'recentAtt'   => $player->attendances()->orderByDesc('date')->limit(14)->get(),
            'evaluations' => $player->evaluations()->orderByDesc('evaluated_at')->limit(3)->get(),
        ]);
    }

    /** صفحة تحديد أيام وساعات الحضور */
    public function availability(Request $request)
    {
        $player = $request->user()->player;

        return view('player.availability', [
            'player' => $player,
            'slots'  => $player->availabilities()->get()->keyBy('weekday'),
        ]);
    }

    public function saveAvailability(Request $request)
    {
        $player = $request->user()->player;

        $request->validate([
            'days'         => ['array'],
            'days.*.start' => ['nullable', 'date_format:H:i'],
            'days.*.end'   => ['nullable', 'date_format:H:i'],
            'days.*.note'  => ['nullable', 'string', 'max:120'],
        ]);

        $days = (array) $request->input('days', []);
        $errors = [];
        $keep = [];

        foreach (array_keys(config('ams.weekdays')) as $wd) {
            $d = $days[$wd] ?? [];
            if (empty($d['on'])) {
                continue;
            }
            if (empty($d['start'])) {
                $errors["days.$wd.start"] = 'حدد ساعة البداية ليوم ' . config("ams.weekdays.$wd");
                continue;
            }
            if (!empty($d['end']) && $d['end'] <= $d['start']) {
                $errors["days.$wd.end"] = 'ساعة النهاية لازم تكون بعد البداية ليوم ' . config("ams.weekdays.$wd");
                continue;
            }
            $keep[$wd] = $d;
        }

        if ($errors) {
            return back()->withInput()->withErrors($errors);
        }

        // نمسح الأيام اللي اتشالت ونحدّث الباقي
        Availability::where('player_id', $player->id)->whereNotIn('weekday', array_keys($keep))->delete();
        foreach ($keep as $wd => $d) {
            Availability::updateOrCreate(
                ['player_id' => $player->id, 'weekday' => $wd],
                ['start_time' => $d['start'], 'end_time' => $d['end'] ?: null, 'note' => $d['note'] ?? null]
            );
        }

        return redirect()->route('player.availability')->with('ok', 'تم حفظ مواعيدك. المدرب هيشوفها فوراً.');
    }

    /** تسجيل الجاهزية اليومية (نوم / إرهاق / ألم / مزاج) */
    public function saveWellness(Request $request)
    {
        $player = $request->user()->player;

        $data = $request->validate([
            'sleep_hours'   => ['nullable', 'numeric', 'min:0', 'max:16'],
            'sleep_quality' => ['required', 'integer', 'between:1,5'],
            'soreness'      => ['required', 'integer', 'between:1,5'],
            'fatigue'       => ['required', 'integer', 'between:1,5'],
            'mood'          => ['required', 'integer', 'between:1,5'],
            'rpe'           => ['nullable', 'integer', 'between:1,10'],
            'note'          => ['nullable', 'string', 'max:200'],
        ], ['required' => 'اختار تقييم لكل بند.', 'between' => 'القيمة غير صحيحة.']);

        WellnessLog::updateOrCreate(
            ['player_id' => $player->id, 'date' => now()->toDateString()],
            $data
        );

        return redirect()->route('player.dashboard')->with('ok', 'تم تسجيل جاهزيتك اليوم. بالتوفيق!');
    }

    /** تقرير اللاعب لنفسه */
    public function report(Request $request, PlayerAnalytics $analytics)
    {
        $player = $request->user()->player;

        return view('reports.player', ReportController::reportData($request, $player, $analytics) + ['backUrl' => route('player.dashboard')]);
    }

    /** تغيير كلمة السر */
    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'اكتب كلمة السر الحالية.',
            'password.min'              => 'كلمة السر لازم تكون 6 حروف على الأقل.',
            'password.confirmed'        => 'تأكيد كلمة السر غير مطابق.',
        ]);

        $user = $request->user();
        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'كلمة السر الحالية غير صحيحة.']);
        }
        $user->update(['password' => $data['password']]);

        return back()->with('ok', 'تم تغيير كلمة السر.');
    }
}
