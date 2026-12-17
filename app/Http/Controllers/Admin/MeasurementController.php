<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Measurement;
use App\Models\Player;
use Illuminate\Http\Request;

/**
 * القياسات الجسمية للاعب (الأدمن بيضيفها، والداشبورد بتعرض آخر قياسين).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class MeasurementController extends Controller
{
    public function store(Request $request, Player $player)
    {
        $rules = ['measured_at' => ['required', 'date', 'before_or_equal:today'], 'note' => ['nullable', 'string', 'max:200']];
        foreach (array_keys(config('ams.measurements')) as $key) {
            $rules[$key] = ['nullable', 'numeric', 'min:0', 'max:999'];
        }
        $data = $request->validate($rules, [
            'measured_at.required' => 'تاريخ القياس مطلوب.',
            'measured_at.before_or_equal' => 'التاريخ لا يمكن أن يكون في المستقبل.',
        ]);

        if (collect($data)->except(['measured_at', 'note'])->filter(fn ($v) => $v !== null && $v !== '')->isEmpty()) {
            return back()->withInput()->withErrors(['measured_at' => 'اكتب قياس واحد على الأقل.']);
        }

        // لو فيه قياس في نفس اليوم بيتحدّث بدل ما يتكرر
        Measurement::updateOrCreate(
            ['player_id' => $player->id, 'measured_at' => $data['measured_at']],
            $data
        );

        return redirect()->route('admin.players.show', [$player, 'tab' => 'measurements'])->with('ok', 'تم حفظ القياسات.');
    }

    public function destroy(Measurement $measurement)
    {
        $player = $measurement->player;
        $measurement->delete();

        return redirect()->route('admin.players.show', [$player, 'tab' => 'measurements'])->with('ok', 'تم حذف القياس.');
    }
}
