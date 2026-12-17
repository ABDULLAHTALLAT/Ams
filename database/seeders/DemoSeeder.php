<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Availability;
use App\Models\Evaluation;
use App\Models\GameStat;
use App\Models\Measurement;
use App\Models\Player;
use App\Models\TestResult;
use App\Models\User;
use App\Models\WellnessLog;
use Illuminate\Database\Seeder;

/**
 * بيانات تجريبية واقعية: 8 لاعبين بحضور 8 أسابيع وقياسات واختبارات ومباريات وتقييمات.
 * الأرقام ثابتة (mt_srand) فالنتيجة نفسها كل مرة. كل اللاعبين كلمة سرهم: password
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Player::exists()) {
            return; // مفيش تكرار لو البيانات موجودة
        }
        mt_srand(2026);

        // [اسم، إنجليزي، رياضة، ميلاد، مستوى، نوع، جنس، مركز، حصص، مواعيد(أيام)، ساعة، ملاحظة طبية]
        $roster = [
            ['يوسف عادل',  'Youssef Adel',  'football',   '2009-03-14', 'advanced',     'team',        'male',   'جناح أيمن',   12, [6, 1, 3], '17:00', 'شد عضلي قديم في الهامسترنج، تمارين Nordic مرتين أسبوعياً.'],
            ['ملك هاني',   'Malak Hany',    'pentathlon', '2012-07-02', 'intermediate', 'small_group', 'female', 'ليزر ران',    12, [0, 2],    '18:30', null],
            ['عمر شريف',   'Omar Sherif',   'swimming',   '2008-11-21', 'elite',        'private',     'male',   '200م حرة',    16, [6, 0, 2, 4], '07:00', 'عناية بالكتف: تمارين دوران خارجي قبل كل حصة.'],
            ['جنى طارق',   'Jana Tarek',    'gymnastics', '2014-01-30', 'advanced',     'small_group', 'female', 'عارضة التوازن', 12, [0, 3],  '16:00', 'ألم بسيط في الرسغ، راقب حجم التمرين.'],
            ['كريم نبيل',  'Karim Nabil',   'basketball', '2007-05-09', 'advanced',     'team',        'male',   'صانع ألعاب',  8,  [1, 3, 5], '19:00', null],
            ['سلمى أشرف',  'Salma Ashraf',  'football',   '2004-09-18', 'elite',        'team',        'female', 'وسط ملعب',    12, [6, 1, 4], '16:00', 'عملية رباط صليبي 2024، تم السماح بالتدريب الكامل.'],
            ['أحمد فتحي',  'Ahmed Fathy',   'fitness',    '1992-02-11', 'beginner',     'private',     'male',   'لياقة عامة',  8,  [2, 5],    '20:00', 'تيبس أسفل الظهر.'],
            ['حمزة وليد',  'Hamza Walid',   'pentathlon', '2011-12-05', 'intermediate', 'small_group', 'male',   'مبارزة',      12, [0, 2],    '18:30', null],
        ];

        $players = [];
        foreach ($roster as $i => $r) {
            [$name, $en, $sport, $dob, $level, $type, $gender, $pos, $pkg, $days, $time, $med] = $r;
            $n = $i + 1;

            $user = User::create([
                'name' => $name, 'email' => "player{$n}@ams.test", 'password' => 'password',
                'role' => 'player', 'is_active' => true,
            ]);

            $player = Player::create([
                'user_id' => $user->id, 'code' => 'P-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                'name' => $name, 'name_en' => $en, 'sport' => $sport, 'position' => $pos, 'level' => $level,
                'gender' => $gender, 'birth_date' => $dob, 'training_type' => $type,
                'phone' => '0100000000' . $n, 'parent_phone' => '0110000000' . $n, 'jersey_number' => $sport === 'football' || $sport === 'basketball' ? 6 + $n : null,
                'dominant_side' => ['right', 'left', 'right'][$n % 3], 'status' => $n === 4 ? 'injured' : 'active',
                'medical_notes' => $med, 'goals' => 'تحسين اللياقة والسرعة والوصول لأفضل نسخة.',
                'package_total' => $pkg, 'package_start' => now()->subDays(56)->toDateString(), 'joined_at' => now()->subMonths(5)->toDateString(),
            ]);
            $players[$n] = $player;

            // مواعيد اللاعب (اللي بيحددها بنفسه)
            foreach ($days as $d) {
                Availability::create(['player_id' => $player->id, 'weekday' => $d, 'start_time' => $time, 'end_time' => date('H:i', strtotime($time) + 5400)]);
            }

            $this->attendance($player, $days, $time, $n);
            $this->measurements($player, $sport);
            $this->tests($player, $sport);
            $this->games($player, $sport);
            $this->wellness($player);

            Evaluation::create([
                'player_id' => $player->id, 'evaluated_at' => now()->subDays(10)->toDateString(),
                'title' => 'تقييم الشهر', 'rating' => mt_rand(6, 9),
                'strengths' => 'التزام ممتاز واستجابة سريعة للتعليمات.',
                'improvements' => 'زيادة قوة الجزء السفلي وتحسين التحمل في آخر الحصة.',
                'next_focus' => 'برنامج قوة 3 أسابيع ثم اختبار CMJ وعدو 20م.',
            ]);
        }
    }

    /** حضور آخر 8 أسابيع حسب أيام اللاعب (مع غياب متتالي للاعبين 5 و8 لإظهار التنبيه) */
    private function attendance(Player $p, array $days, string $time, int $n): void
    {
        $rows = [];
        for ($off = -56; $off <= 0; $off++) {
            $date = now()->addDays($off);
            if (!in_array($date->dayOfWeek, $days, true)) {
                continue;
            }
            $v = mt_rand(1, 100) / 100;
            $status = $v < .78 ? 'P' : ($v < .87 ? 'L' : ($v < .94 ? 'A' : ($v < .97 ? 'E' : 'I')));
            $in = in_array($status, ['P', 'L'], true) ? date('H:i', strtotime($time) + ($status === 'L' ? 600 : mt_rand(-300, 120))) : null;
            $rows[] = [
                'player_id' => $p->id, 'date' => $date->toDateString(), 'status' => $status,
                'check_in' => $in, 'check_out' => $in ? date('H:i', strtotime($in) + 5400) : null,
                'created_at' => now(), 'updated_at' => now(),
            ];
        }
        // آخر يومين غياب للاعبين 5 و 8
        if (in_array($n, [5, 8], true) && count($rows) >= 2) {
            foreach ([count($rows) - 1, count($rows) - 2] as $k) {
                $rows[$k]['status'] = 'A'; $rows[$k]['check_in'] = null; $rows[$k]['check_out'] = null;
            }
        }
        Attendance::insert($rows);
    }

    /** 3 قياسات (قبل 60 / 30 / 3 يوم) */
    private function measurements(Player $p, string $sport): void
    {
        $base = ['football' => [172, 63, 13, 30], 'pentathlon' => [152, 42, 15, 18], 'swimming' => [181, 74, 11, 36],
                 'gymnastics' => [140, 33, 14, 14], 'basketball' => [188, 78, 12, 36], 'fitness' => [176, 88, 24, 31]][$sport];
        foreach ([60, 30, 3] as $i => $ago) {
            $trend = $sport === 'fitness' ? -1 : 0.4;
            Measurement::create([
                'player_id' => $p->id, 'measured_at' => now()->subDays($ago)->toDateString(),
                'height' => $base[0] + $i * 0.3,
                'weight' => round($base[1] + $i * $trend * 1.2, 1),
                'body_fat' => round($base[2] - $i * 0.6, 1),
                'muscle_mass' => round($base[3] + $i * 0.5, 1),
                'waist' => round(70 + $base[1] / 10 - $i * 0.5, 1),
                'chest' => round(85 + $base[1] / 8, 1), 'arm' => round(27 + $i * 0.3, 1), 'thigh' => round(50 + $i * 0.4, 1),
                'resting_hr' => 66 - $i * 2,
            ]);
        }
    }

    /** اختبارات في 3 تواريخ (تحسن تدريجي) */
    private function tests(Player $p, string $sport): void
    {
        $base = ['cmj' => 31, 'broad' => 205, 'push' => 24, 'core' => 85, 's20' => 3.5, 's30' => 4.7, 'yoyo' => 1200, 'fms' => 14, 'sit' => 26];
        $scale = ['football' => 1.05, 'basketball' => 1.1, 'swimming' => 1.0, 'pentathlon' => 0.95, 'gymnastics' => 1.0, 'fitness' => 0.85][$sport];
        $dir = ['s20' => -1, 's30' => -1];
        foreach ([[70, 0], [35, 1], [5, 2]] as [$ago, $step]) {
            foreach ($base as $key => $v) {
                $isTime = isset($dir[$key]);
                $val = $isTime
                    ? round($v / $scale - $step * 0.06, 2)
                    : round($v * $scale * (1 + $step * 0.04), $key === 'fms' || $key === 'push' ? 0 : 1);
                TestResult::create(['player_id' => $p->id, 'test_key' => $key, 'value' => $val, 'tested_at' => now()->subDays($ago)->toDateString()]);
            }
        }
    }

    /** مباريات حسب رياضة اللاعب */
    private function games(Player $p, string $sport): void
    {
        $rivals = ['الأهلي', 'الزمالك', 'بيراميدز', 'سموحة', 'المقاولون', 'إنبي'];
        for ($g = 0; $g < 5; $g++) {
            $metrics = match ($sport) {
                'football'   => ['goals' => mt_rand(0, 2), 'assists' => mt_rand(0, 2), 'shots' => mt_rand(1, 5), 'key_passes' => mt_rand(0, 4), 'tackles' => mt_rand(0, 5)],
                'basketball' => ['points' => mt_rand(8, 28), 'rebounds' => mt_rand(2, 11), 'assists' => mt_rand(1, 9), 'steals' => mt_rand(0, 4)],
                'swimming'   => ['distance_m' => 200, 'time_sec' => round(128 - $g * 0.7 + mt_rand(-5, 5) / 10, 2)],
                'pentathlon' => ['fencing_pts' => mt_rand(180, 250), 'swim_pts' => mt_rand(220, 290), 'laser_run_pts' => mt_rand(480, 560), 'total_points' => mt_rand(1100, 1350)],
                'gymnastics' => ['floor' => round(11 + mt_rand(0, 25) / 10, 1), 'beam' => round(10.5 + mt_rand(0, 25) / 10, 1), 'total_score' => round(44 + mt_rand(0, 40) / 10, 1)],
                default      => ['score' => mt_rand(60, 95)],
            };
            $team = in_array($sport, ['football', 'basketball'], true);
            $res = ['win', 'win', 'draw', 'loss'][mt_rand(0, 3)];
            GameStat::create([
                'player_id' => $p->id, 'played_at' => now()->subDays(8 + $g * 9)->toDateString(),
                'competition' => $team ? 'دوري الناشئين' : 'بطولة الجمهورية', 'opponent' => $team ? $rivals[array_rand($rivals)] : null,
                'result' => $team ? $res : null, 'score' => $team ? mt_rand(0, 4) . '-' . mt_rand(0, 3) : null,
                'minutes' => $team ? mt_rand(45, 90) : null, 'rating' => round(6 + mt_rand(0, 30) / 10, 1),
                'rank' => $team ? null : mt_rand(1, 8), 'medal' => (!$team && $g === 0) ? 'silver' : null,
                'metrics' => $metrics,
            ]);
        }
    }

    /** جاهزية آخر 10 أيام */
    private function wellness(Player $p): void
    {
        for ($d = 9; $d >= 0; $d--) {
            WellnessLog::create([
                'player_id' => $p->id, 'date' => now()->subDays($d)->toDateString(),
                'sleep_hours' => mt_rand(12, 18) / 2, 'sleep_quality' => mt_rand(3, 5), 'soreness' => mt_rand(1, 4),
                'fatigue' => mt_rand(1, 4), 'mood' => mt_rand(3, 5), 'rpe' => mt_rand(4, 9),
            ]);
        }
    }
}
