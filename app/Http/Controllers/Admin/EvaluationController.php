<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Player;
use Illuminate\Http\Request;

/**
 * تقييمات المدرب للاعب (نقاط القوة / التطوير / تركيز المرحلة القادمة).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class EvaluationController extends Controller
{
    public function store(Request $request, Player $player)
    {
        $data = $request->validate([
            'evaluated_at' => ['required', 'date'],
            'title'        => ['required', 'string', 'max:150'],
            'rating'       => ['nullable', 'integer', 'min:1', 'max:10'],
            'strengths'    => ['nullable', 'string', 'max:2000'],
            'improvements' => ['nullable', 'string', 'max:2000'],
            'next_focus'   => ['nullable', 'string', 'max:2000'],
        ], ['title.required' => 'عنوان التقييم مطلوب.']);

        $player->evaluations()->create($data);

        return redirect()->route('admin.players.show', [$player, 'tab' => 'evaluations'])->with('ok', 'تم حفظ التقييم.');
    }

    public function destroy(Evaluation $evaluation)
    {
        $player = $evaluation->player;
        $evaluation->delete();

        return redirect()->route('admin.players.show', [$player, 'tab' => 'evaluations'])->with('ok', 'تم حذف التقييم.');
    }
}
