<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameStat;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * أرقام اللاعب في المباريات والبطولات. المقاييس بتتغير حسب رياضة اللاعب.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class GameStatController extends Controller
{
    public function store(Request $request, Player $player)
    {
        $data = $request->validate([
            'played_at'   => ['required', 'date'],
            'competition' => ['nullable', 'string', 'max:150'],
            'opponent'    => ['nullable', 'string', 'max:150'],
            'result'      => ['nullable', Rule::in(array_keys(config('ams.results')))],
            'score'       => ['nullable', 'string', 'max:30'],
            'minutes'     => ['nullable', 'integer', 'min:0', 'max:600'],
            'rating'      => ['nullable', 'numeric', 'min:1', 'max:10'],
            'rank'        => ['nullable', 'integer', 'min:1', 'max:999'],
            'medal'       => ['nullable', Rule::in(array_keys(config('ams.medals')))],
            'notes'       => ['nullable', 'string', 'max:300'],
            'metrics'     => ['array'],
            'metrics.*'   => ['nullable', 'numeric', 'min:0', 'max:99999'],
        ], ['played_at.required' => 'تاريخ المباراة مطلوب.']);

        // نحتفظ فقط بمقاييس رياضة اللاعب ونستبعد الفاضي
        $allowed = array_keys(config("ams.sports.{$player->sport}.metrics", []));
        $metrics = collect($data['metrics'] ?? [])
            ->only($allowed)
            ->filter(fn ($v) => $v !== null && $v !== '')
            ->map(fn ($v) => $v + 0)
            ->all();

        $data['metrics'] = $metrics ?: null;
        $player->gameStats()->create($data);

        return redirect()->route('admin.players.show', [$player, 'tab' => 'games'])->with('ok', 'تم تسجيل أرقام المباراة.');
    }

    public function destroy(GameStat $game)
    {
        $player = $game->player;
        $game->delete();

        return redirect()->route('admin.players.show', [$player, 'tab' => 'games'])->with('ok', 'تم حذف المباراة.');
    }
}
