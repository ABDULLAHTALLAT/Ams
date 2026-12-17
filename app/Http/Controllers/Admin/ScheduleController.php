<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Availability;

/**
 * جدول الأسبوع: مين متاح في كل يوم وساعة كام (من اللي حدده اللاعبين).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class ScheduleController extends Controller
{
    public function index()
    {
        $all = Availability::with('player')->orderBy('start_time')->get()
            ->filter(fn ($a) => $a->player && $a->player->status !== 'paused')
            ->groupBy('weekday');

        return view('admin.schedule', ['byDay' => $all]);
    }
}
