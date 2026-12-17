<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\User;
use App\Services\PlayerAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * إدارة اللاعبين: قائمة، إضافة، تعديل، حذف، وداشبورد اللاعب الفردي.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $players = Player::query()
            ->search($request->query('q'))
            ->when($request->query('sport'), fn ($q, $v) => $q->where('sport', $v))
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->orderBy('name')
            ->get();

        return view('admin.players.index', compact('players'));
    }

    public function create()
    {
        return view('admin.players.form', ['player' => new Player([
            'sport' => 'football', 'level' => 'beginner', 'gender' => 'male',
            'training_type' => 'private', 'status' => 'active', 'package_total' => 12,
            'package_start' => now()->toDateString(), 'joined_at' => now()->toDateString(),
        ])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $acct = $this->validatedAccount($request, null);

        DB::transaction(function () use ($request, $data, $acct, &$player) {
            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('players', 'public');
            }
            $data['code'] = Player::nextCode();

            // إنشاء حساب دخول للاعب (اختياري)
            if ($acct) {
                $user = User::create([
                    'name' => $data['name'], 'email' => $acct['email'], 'password' => $acct['password'],
                    'role' => 'player', 'phone' => $data['phone'] ?? null, 'is_active' => true,
                ]);
                $data['user_id'] = $user->id;
            }
            $player = Player::create($data);
        });

        return redirect()->route('admin.players.show', $player)->with('ok', 'تمت إضافة اللاعب بنجاح.');
    }

    /** داشبورد اللاعب الفردي (الأدمن بيدير كل بياناته من هنا) */
    public function show(Player $player, PlayerAnalytics $analytics, Request $request)
    {
        $tab = $request->query('tab', 'overview');
        $data = $analytics->overview($player);

        return view('admin.players.show', $data + [
            'player' => $player->load('user'),
            'tab'    => $tab,
            'attendances'  => $player->attendances()->orderByDesc('date')->limit(60)->get(),
            'measureList'  => $player->measurements()->orderByDesc('measured_at')->get(),
            'testList'     => $player->testResults()->orderByDesc('tested_at')->orderByDesc('id')->get(),
            'evaluations'  => $player->evaluations()->orderByDesc('evaluated_at')->get(),
            'analytics'    => $analytics,
        ]);
    }

    public function edit(Player $player)
    {
        return view('admin.players.form', ['player' => $player->load('user')]);
    }

    public function update(Request $request, Player $player)
    {
        $data = $this->validated($request);
        $acct = $this->validatedAccount($request, $player);

        DB::transaction(function () use ($request, $data, $acct, $player) {
            if ($request->hasFile('photo')) {
                if ($player->photo) {
                    Storage::disk('public')->delete($player->photo);
                }
                $data['photo'] = $request->file('photo')->store('players', 'public');
            }

            if ($acct) {
                if ($player->user) {
                    $upd = ['name' => $data['name'], 'email' => $acct['email']];
                    if (!empty($acct['password'])) { $upd['password'] = $acct['password']; }
                    $player->user->update($upd);
                } else {
                    $user = User::create([
                        'name' => $data['name'], 'email' => $acct['email'], 'password' => $acct['password'],
                        'role' => 'player', 'phone' => $data['phone'] ?? null, 'is_active' => true,
                    ]);
                    $data['user_id'] = $user->id;
                }
            }
            if ($player->user) {
                $player->user->update(['is_active' => $request->boolean('account_active', true)]);
            }
            $player->update($data);
        });

        return redirect()->route('admin.players.show', $player)->with('ok', 'تم حفظ التعديلات.');
    }

    public function destroy(Player $player)
    {
        if ($player->photo) {
            Storage::disk('public')->delete($player->photo);
        }
        $user = $player->user;
        $player->delete();
        $user?->delete();

        return redirect()->route('admin.players.index')->with('ok', 'تم حذف اللاعب وكل بياناته.');
    }

    // ---------------------------------------------------------------

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:120'],
            'name_en'       => ['nullable', 'string', 'max:120'],
            'sport'         => ['required', Rule::in(array_keys(config('ams.sports')))],
            'position'      => ['nullable', 'string', 'max:60'],
            'level'         => ['required', Rule::in(array_keys(config('ams.levels')))],
            'gender'        => ['required', Rule::in(['male', 'female'])],
            'birth_date'    => ['nullable', 'date', 'before:today'],
            'training_type' => ['required', Rule::in(array_keys(config('ams.training_types')))],
            'phone'         => ['nullable', 'string', 'max:30'],
            'parent_phone'  => ['nullable', 'string', 'max:30'],
            'jersey_number' => ['nullable', 'integer', 'min:0', 'max:999'],
            'dominant_side' => ['nullable', Rule::in(['right', 'left', 'both'])],
            'status'        => ['required', Rule::in(array_keys(config('ams.player_status')))],
            'medical_notes' => ['nullable', 'string', 'max:3000'],
            'goals'         => ['nullable', 'string', 'max:3000'],
            'package_total' => ['required', 'integer', 'min:0', 'max:500'],
            'package_start' => ['nullable', 'date'],
            'joined_at'     => ['nullable', 'date'],
            'photo'         => ['nullable', 'image', 'max:4096'],
        ], $this->messages());

        unset($data['photo']);
        return $data;
    }

    /** التحقق من بيانات حساب الدخول (لو الأدمن كتب إيميل) */
    private function validatedAccount(Request $request, ?Player $player): ?array
    {
        if (!$request->filled('email')) {
            return null;
        }
        $userId = $player?->user_id;
        $rules = [
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password' => [$userId ? 'nullable' : 'required', 'string', 'min:6'],
        ];
        return $request->validate($rules, [
            'email.unique'      => 'البريد ده مستخدم قبل كده.',
            'password.required' => 'اكتب كلمة سر للاعب (6 حروف على الأقل).',
            'password.min'      => 'كلمة السر لازم تكون 6 حروف على الأقل.',
        ]);
    }

    private function messages(): array
    {
        return [
            'name.required'    => 'اسم اللاعب مطلوب.',
            'birth_date.before'=> 'تاريخ الميلاد لازم يكون قبل النهاردة.',
            'photo.image'      => 'الملف لازم يكون صورة.',
            'photo.max'        => 'حجم الصورة أقصاه 4 ميجا.',
        ];
    }
}
