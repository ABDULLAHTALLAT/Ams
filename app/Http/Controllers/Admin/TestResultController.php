<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\TestResult;
use Illuminate\Http\Request;

/**
 * نتائج الاختبارات البدنية: الأدمن بيدخل أكتر من اختبار في نفس اليوم.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class TestResultController extends Controller
{
    public function store(Request $request, Player $player)
    {
        $request->validate([
            'tested_at' => ['required', 'date', 'before_or_equal:today'],
            'tests'     => ['array'],
            'tests.*'   => ['nullable', 'numeric', 'min:0', 'max:99999'],
        ], ['tested_at.required' => 'تاريخ الاختبار مطلوب.']);

        $n = 0;
        foreach ((array) $request->input('tests', []) as $key => $value) {
            if ($value === null || $value === '' || !config("ams.tests.{$key}")) {
                continue;
            }
            TestResult::updateOrCreate(
                ['player_id' => $player->id, 'test_key' => $key, 'tested_at' => $request->input('tested_at')],
                ['value' => $value]
            );
            $n++;
        }

        if (!$n) {
            return back()->withInput()->withErrors(['tested_at' => 'اكتب نتيجة اختبار واحد على الأقل.']);
        }

        return redirect()->route('admin.players.show', [$player, 'tab' => 'tests'])->with('ok', "تم حفظ {$n} نتيجة.");
    }

    public function destroy(TestResult $test)
    {
        $player = $test->player;
        $test->delete();

        return redirect()->route('admin.players.show', [$player, 'tab' => 'tests'])->with('ok', 'تم حذف النتيجة.');
    }
}
