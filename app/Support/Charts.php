<?php

namespace App\Support;

/**
 * مولّد رسوم SVG خفيفة (خطوط / أعمدة / دونات / حلقة نسبة) من غير أي مكتبات خارجية.
 * الرسوم بتشتغل في الشاشة وفي الطباعة (PDF) وبتتجاوب مع الموبايل بفضل viewBox.
 * كل النصوص بتعدّي على e() علشان تفادي أي XSS.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class Charts
{
    /**
     * رسم خطي.
     * @param array  $points  [[label, value], ...] مرتبة زمنياً
     * @param string $color   لون الخط
     * @param string $unit    وحدة تظهر على آخر قيمة
     */
    public static function line(array $points, string $color = '#10B981', string $unit = '', int $h = 190): string
    {
        $points = array_values(array_filter($points, fn ($p) => $p[1] !== null));
        $n = count($points);
        if ($n === 0) {
            return '<div class="empty">لا توجد بيانات كافية للرسم</div>';
        }

        $w = 600; $pl = 40; $pr = 16; $pt = 22; $pb = 28;
        $vals = array_map(fn ($p) => (float) $p[1], $points);
        $min = min($vals); $max = max($vals);
        if ($min === $max) { $min -= 1; $max += 1; }
        $pad = ($max - $min) * 0.12;
        $min -= $pad; $max += $pad;

        $x = fn (int $i) => $n === 1 ? $w / 2 : $pl + ($w - $pl - $pr) * $i / ($n - 1);
        $y = fn (float $v) => $pt + ($h - $pt - $pb) * (1 - ($v - $min) / ($max - $min));

        $svg = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" xmlns="http://www.w3.org/2000/svg">';

        // خطوط الشبكة (4 مستويات)
        for ($g = 0; $g <= 3; $g++) {
            $val = $min + ($max - $min) * $g / 3;
            $gy = round($y($val), 1);
            $svg .= '<line x1="' . $pl . '" x2="' . ($w - $pr) . '" y1="' . $gy . '" y2="' . $gy . '" class="grid"/>';
            $svg .= '<text x="' . ($pl - 6) . '" y="' . ($gy + 3) . '" text-anchor="end">' . e(self::num($val)) . '</text>';
        }

        $line = ''; $area = '';
        foreach ($points as $i => $p) {
            $px = round($x($i), 1); $py = round($y((float) $p[1]), 1);
            $line .= ($i ? ' ' : '') . $px . ',' . $py;
        }
        if ($n > 1) {
            $area = $pl . ',' . ($h - $pb) . ' ' . $line . ' ' . round($x($n - 1), 1) . ',' . ($h - $pb);
            $svg .= '<polygon points="' . $area . '" fill="' . e($color) . '" opacity=".12"/>';
            $svg .= '<polyline points="' . $line . '" fill="none" stroke="' . e($color) . '" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>';
        }

        $step = max(1, (int) ceil($n / 6));
        foreach ($points as $i => $p) {
            $px = round($x($i), 1); $py = round($y((float) $p[1]), 1);
            $svg .= '<circle cx="' . $px . '" cy="' . $py . '" r="4" fill="' . e($color) . '"><title>' . e($p[0] . ': ' . self::num((float) $p[1]) . ' ' . $unit) . '</title></circle>';
            if ($i % $step === 0 || $i === $n - 1) {
                $svg .= '<text x="' . $px . '" y="' . ($h - 8) . '" text-anchor="middle">' . e($p[0]) . '</text>';
            }
        }
        // قيمة آخر نقطة
        $lx = round($x($n - 1), 1); $ly = round($y((float) end($points)[1]), 1);
        $svg .= '<text x="' . $lx . '" y="' . ($ly - 9) . '" text-anchor="middle" class="val">' . e(self::num((float) end($points)[1])) . '</text>';

        return $svg . '</svg>';
    }

    /**
     * أعمدة عمودية.
     * @param array $bars [[label, value, color?], ...]
     */
    public static function bars(array $bars, ?float $maxValue = null, string $color = '#10B981', string $suffix = '', int $h = 190): string
    {
        $n = count($bars);
        if ($n === 0) {
            return '<div class="empty">لا توجد بيانات</div>';
        }
        $w = 600; $pl = 34; $pr = 10; $pt = 20; $pb = 28;
        $max = $maxValue ?? max(1, ...array_map(fn ($b) => (float) $b[1], $bars));
        $slot = ($w - $pl - $pr) / $n;
        $bw = min(46, $slot * 0.62);

        $svg = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" xmlns="http://www.w3.org/2000/svg">';
        for ($g = 0; $g <= 2; $g++) {
            $val = $max * $g / 2;
            $gy = round($pt + ($h - $pt - $pb) * (1 - $g / 2), 1);
            $svg .= '<line x1="' . $pl . '" x2="' . ($w - $pr) . '" y1="' . $gy . '" y2="' . $gy . '" class="grid"/>';
            $svg .= '<text x="' . ($pl - 5) . '" y="' . ($gy + 3) . '" text-anchor="end">' . e(self::num($val)) . '</text>';
        }
        foreach ($bars as $i => $b) {
            $v = (float) $b[1];
            $bh = ($h - $pt - $pb) * min(1, $v / $max);
            $bx = $pl + $slot * $i + ($slot - $bw) / 2;
            $by = $h - $pb - $bh;
            $c = $b[2] ?? $color;
            $svg .= '<rect x="' . round($bx, 1) . '" y="' . round($by, 1) . '" width="' . round($bw, 1) . '" height="' . round(max(0, $bh), 1) . '" rx="5" fill="' . e($c) . '"><title>' . e($b[0] . ': ' . self::num($v) . $suffix) . '</title></rect>';
            $svg .= '<text x="' . round($bx + $bw / 2, 1) . '" y="' . round($by - 5, 1) . '" text-anchor="middle" class="val">' . e(self::num($v) . $suffix) . '</text>';
            $svg .= '<text x="' . round($bx + $bw / 2, 1) . '" y="' . ($h - 9) . '" text-anchor="middle">' . e($b[0]) . '</text>';
        }
        return $svg . '</svg>';
    }

    /**
     * دونات.
     * @param array $segments [[label, value, color], ...]
     */
    public static function donut(array $segments, string $center = '', string $sub = '', int $size = 170): string
    {
        $total = array_sum(array_map(fn ($s) => (float) $s[1], $segments));
        $r = 60; $c = 2 * M_PI * $r; $off = 0;

        $svg = '<svg class="donut" viewBox="0 0 160 160" width="' . $size . '" height="' . $size . '" role="img" xmlns="http://www.w3.org/2000/svg">';
        $svg .= '<circle cx="80" cy="80" r="' . $r . '" fill="none" stroke="var(--soft)" stroke-width="18"/>';
        if ($total > 0) {
            foreach ($segments as $s) {
                $len = $c * ((float) $s[1] / $total);
                if ($len <= 0) { continue; }
                $svg .= '<circle cx="80" cy="80" r="' . $r . '" fill="none" stroke="' . e($s[2]) . '" stroke-width="18" stroke-dasharray="' . round($len, 2) . ' ' . round($c - $len, 2) . '" stroke-dashoffset="' . round(-$off, 2) . '" transform="rotate(-90 80 80)"><title>' . e($s[0] . ': ' . self::num((float) $s[1])) . '</title></circle>';
                $off += $len;
            }
        }
        $svg .= '<text x="80" y="' . ($sub ? 80 : 86) . '" text-anchor="middle" class="big">' . e($center) . '</text>';
        if ($sub) {
            $svg .= '<text x="80" y="98" text-anchor="middle" class="small">' . e($sub) . '</text>';
        }
        return $svg . '</svg>';
    }

    /** حلقة نسبة مئوية (مثلاً نسبة الحضور) */
    public static function ring(?float $percent, string $color = '#10B981', string $label = '', int $size = 120): string
    {
        $p = $percent === null ? 0 : max(0, min(100, $percent));
        $r = 48; $c = 2 * M_PI * $r;
        $svg = '<svg class="donut" viewBox="0 0 120 120" width="' . $size . '" height="' . $size . '" role="img" xmlns="http://www.w3.org/2000/svg">';
        $svg .= '<circle cx="60" cy="60" r="' . $r . '" fill="none" stroke="var(--soft)" stroke-width="11"/>';
        $svg .= '<circle cx="60" cy="60" r="' . $r . '" fill="none" stroke="' . e($color) . '" stroke-width="11" stroke-linecap="round" stroke-dasharray="' . round($c * $p / 100, 2) . ' ' . round($c, 2) . '" transform="rotate(-90 60 60)"/>';
        $svg .= '<text x="60" y="' . ($label ? 62 : 67) . '" text-anchor="middle" class="big">' . ($percent === null ? '—' : e(self::num($p)) . '%') . '</text>';
        if ($label) {
            $svg .= '<text x="60" y="80" text-anchor="middle" class="small">' . e($label) . '</text>';
        }
        return $svg . '</svg>';
    }

    /** خط صغير مختصر (Sparkline) للكروت */
    public static function spark(array $values, string $color = '#10B981'): string
    {
        $values = array_values(array_filter(array_map('floatval', $values), fn ($v) => true));
        $n = count($values);
        if ($n < 2) {
            return '';
        }
        $w = 100; $h = 28; $min = min($values); $max = max($values);
        if ($min === $max) { $max = $min + 1; }
        $pts = [];
        foreach ($values as $i => $v) {
            $pts[] = round($w * $i / ($n - 1), 1) . ',' . round($h - 3 - ($h - 6) * ($v - $min) / ($max - $min), 1);
        }
        return '<svg class="spark" viewBox="0 0 ' . $w . ' ' . $h . '" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><polyline points="' . implode(' ', $pts) . '" fill="none" stroke="' . e($color) . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    /** تنسيق رقم: يحذف الأصفار الزائدة */
    public static function num(float $v): string
    {
        return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
    }
}
