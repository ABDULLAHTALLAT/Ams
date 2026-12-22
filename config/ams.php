<?php

/**
 * ============================================================
 *  إعدادات نظام AMS (Athlete Management System)
 * ============================================================
 *  كل القوائم الثابتة (الرياضات، الاختبارات، الحالات...) موجودة هنا
 *  علشان تقدر تعدّلها بسهولة من غير ما تلمس الكود.
 *
 * @author  Abdullah Tallat <tallata363@gmail.com>
 */

return [

    // اسم المدرب والعلامة التجارية اللي بتظهر في التقارير
    'coach_name'  => env('AMS_COACH_NAME', 'Coach Amir Badea'),
    'coach_title' => env('AMS_COACH_TITLE', 'Strength & Conditioning · Fitness Coach'),

    // صور الواجهة (Unsplash - ترخيص مجاني). غيّر الروابط براحتك.
    'images' => [
        'login'  => 'https://unsplash.com/photos/1-nuy7fD3fw/download?force=true&w=1800',
        'banner' => 'https://unsplash.com/photos/lAB4lRUKc0Q/download?force=true&w=1600',
        'player' => 'https://unsplash.com/photos/R9hR2inD8YA/download?force=true&w=1600',
    ],

    // ------------------------------------------------------------
    // الرياضات + مقاييس المباراة الخاصة بكل رياضة
    // كل مقياس: [الاسم بالعربي، طريقة التجميع sum|avg|max|min]
    // ------------------------------------------------------------
    'sports' => [
        'football' => [
            'label' => 'كرة القدم', 'color' => '#10B981',
            'metrics' => [
                'goals'           => ['أهداف', 'sum'],
                'assists'         => ['تمريرات حاسمة', 'sum'],
                'shots'           => ['تسديدات', 'sum'],
                'shots_on_target' => ['تسديدات على المرمى', 'sum'],
                'key_passes'      => ['تمريرات مفتاحية', 'sum'],
                'tackles'         => ['افتكاك كرة', 'sum'],
                'yellow_cards'    => ['إنذارات', 'sum'],
                'red_cards'       => ['طرد', 'sum'],
            ],
        ],
        'basketball' => [
            'label' => 'كرة السلة', 'color' => '#F59E0B',
            'metrics' => [
                'points'    => ['نقاط', 'sum'],
                'rebounds'  => ['ريباوند', 'sum'],
                'assists'   => ['تمريرات حاسمة', 'sum'],
                'steals'    => ['سرقات', 'sum'],
                'blocks'    => ['تصديات', 'sum'],
                'turnovers' => ['خسارة كرة', 'sum'],
                'fouls'     => ['أخطاء', 'sum'],
            ],
        ],
        'swimming' => [
            'label' => 'السباحة', 'color' => '#38BDF8',
            'metrics' => [
                'distance_m' => ['المسافة (م)', 'max'],
                'time_sec'   => ['الزمن (ث)', 'min'],
                'pb_count'   => ['أرقام شخصية جديدة', 'sum'],
            ],
        ],
        'pentathlon' => [
            'label' => 'الخماسي الحديث', 'color' => '#A78BFA',
            'metrics' => [
                'fencing_pts'   => ['مبارزة (نقاط)', 'avg'],
                'swim_pts'      => ['سباحة (نقاط)', 'avg'],
                'ride_pts'      => ['فروسية (نقاط)', 'avg'],
                'laser_run_pts' => ['ليزر ران (نقاط)', 'avg'],
                'total_points'  => ['المجموع', 'max'],
            ],
        ],
        'gymnastics' => [
            'label' => 'الجمباز', 'color' => '#F472B6',
            'metrics' => [
                'floor'       => ['حركات أرضية', 'avg'],
                'vault'       => ['حصان القفز', 'avg'],
                'bars'        => ['عقلة', 'avg'],
                'beam'        => ['عارضة التوازن', 'avg'],
                'total_score' => ['المجموع', 'max'],
            ],
        ],
        'fitness' => [
            'label' => 'لياقة عامة', 'color' => '#94A3B8',
            'metrics' => [
                'score' => ['النتيجة', 'max'],
            ],
        ],
    ],

    'levels' => [
        'beginner'     => 'مبتدئ',
        'intermediate' => 'متوسط',
        'advanced'     => 'متقدم',
        'elite'        => 'نخبة',
    ],

    'training_types' => [
        'private'     => 'خاص',
        'small_group' => 'مجموعة صغيرة',
        'team'        => 'فريق',
    ],

    'player_status' => [
        'active'  => ['نشط',   'up'],
        'injured' => ['مصاب',  'down'],
        'paused'  => ['موقوف', 'gold'],
    ],

    // ------------------------------------------------------------
    // حالات الحضور اليومي: [الاسم، اللون، يُحسب كحضور؟، يدخل في النسبة؟]
    // ------------------------------------------------------------
    'attendance' => [
        'P' => ['label' => 'حاضر',  'color' => '#10B981', 'attended' => true,  'counted' => true],
        'L' => ['label' => 'متأخر', 'color' => '#F59E0B', 'attended' => true,  'counted' => true],
        'A' => ['label' => 'غائب',  'color' => '#EF4444', 'attended' => false, 'counted' => true],
        'E' => ['label' => 'بعذر',  'color' => '#38BDF8', 'attended' => false, 'counted' => false],
        'I' => ['label' => 'مصاب',  'color' => '#A78BFA', 'attended' => false, 'counted' => false],
    ],

    // أيام الأسبوع (رقم Carbon: 0 = الأحد ... 6 = السبت) بترتيب أسبوع العمل المصري
    'week_order' => [6, 0, 1, 2, 3, 4, 5],
    'weekdays' => [
        0 => 'الأحد', 1 => 'الإثنين', 2 => 'الثلاثاء', 3 => 'الأربعاء',
        4 => 'الخميس', 5 => 'الجمعة', 6 => 'السبت',
    ],

    // ------------------------------------------------------------
    // فئات وبطارية الاختبارات البدنية
    //  dir:  1 = الأعلى أفضل ، -1 = الأقل أفضل (زمن) ، 0 = محايد
    // ------------------------------------------------------------
    'test_categories' => [
        'power'  => 'القوة والقدرة',
        'speed'  => 'السرعة والرشاقة',
        'endur'  => 'التحمل',
        'mob'    => 'المرونة والفحص الحركي',
    ],

    'tests' => [
        // القوة والقدرة
        'cmj'     => ['name' => 'القفز العمودي CMJ',   'unit' => 'سم',   'cat' => 'power', 'dir' => 1],
        'broad'   => ['name' => 'الوثب العريض',        'unit' => 'سم',   'cat' => 'power', 'dir' => 1],
        'push'    => ['name' => 'ضغط (أقصى عدد)',      'unit' => 'عدة',  'cat' => 'power', 'dir' => 1],
        'pull'    => ['name' => 'عقلة (أقصى عدد)',     'unit' => 'عدة',  'cat' => 'power', 'dir' => 1],
        'core'    => ['name' => 'ثبات الجذع Plank',    'unit' => 'ث',    'cat' => 'power', 'dir' => 1],
        'squat'   => ['name' => '1RM سكوات',           'unit' => 'كجم',  'cat' => 'power', 'dir' => 1],
        'bench'   => ['name' => '1RM بنش',             'unit' => 'كجم',  'cat' => 'power', 'dir' => 1],
        // السرعة والرشاقة
        's10'     => ['name' => 'عدو 10م',             'unit' => 'ث',    'cat' => 'speed', 'dir' => -1],
        's20'     => ['name' => 'عدو 20م',             'unit' => 'ث',    'cat' => 'speed', 'dir' => -1],
        's30'     => ['name' => 'عدو 30م',             'unit' => 'ث',    'cat' => 'speed', 'dir' => -1],
        'ttest'   => ['name' => 'T-Test',              'unit' => 'ث',    'cat' => 'speed', 'dir' => -1],
        'pro'     => ['name' => 'Pro Agility 5-10-5',  'unit' => 'ث',    'cat' => 'speed', 'dir' => -1],
        // التحمل
        'yoyo'    => ['name' => 'Yo-Yo IR1',           'unit' => 'م',    'cat' => 'endur', 'dir' => 1],
        'beep'    => ['name' => 'Beep Test',           'unit' => 'مستوى','cat' => 'endur', 'dir' => 1],
        'run1k'   => ['name' => 'جري 1 كم',            'unit' => 'ث',    'cat' => 'endur', 'dir' => -1],
        'hrr'     => ['name' => 'استشفاء النبض (دقيقة)','unit' => 'نبضة','cat' => 'endur', 'dir' => 1],
        // المرونة والفحص الحركي
        'fms'     => ['name' => 'FMS',                 'unit' => '/21',  'cat' => 'mob',   'dir' => 1],
        'sit'     => ['name' => 'ثني الجذع Sit & Reach','unit' => 'سم',  'cat' => 'mob',   'dir' => 1],
    ],

    // ------------------------------------------------------------
    // القياسات الجسمية: [الاسم، الوحدة، الاتجاه الأفضل]
    // ------------------------------------------------------------
    'measurements' => [
        'height'     => ['الطول',          'سم',   0],
        'weight'     => ['الوزن',          'كجم',  0],
        'body_fat'   => ['نسبة الدهون',    '%',   -1],
        'muscle_mass'=> ['الكتلة العضلية', 'كجم',  1],
        'chest'      => ['محيط الصدر',     'سم',   0],
        'waist'      => ['محيط الوسط',     'سم',  -1],
        'hips'       => ['محيط الحوض',     'سم',   0],
        'arm'        => ['محيط الذراع',    'سم',   1],
        'thigh'      => ['محيط الفخذ',     'سم',   1],
        'resting_hr' => ['نبض الراحة',     'نبضة',-1],
    ],

    'medals' => ['gold' => 'ذهبية', 'silver' => 'فضية', 'bronze' => 'برونزية'],
    'results' => ['win' => 'فوز', 'draw' => 'تعادل', 'loss' => 'خسارة'],

    // تنبيهات الداشبورد
    'alerts' => [
        'consecutive_absences' => 2,   // غياب متتالي
        'low_package'          => 2,   // حصص متبقية قليلة
    ],
];
