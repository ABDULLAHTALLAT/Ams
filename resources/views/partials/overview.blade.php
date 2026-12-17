{{--
  نظرة عامة على اللاعب (مشتركة بين داشبورد الأدمن وداشبورد اللاعب).
  المتغيرات: $player, $attendance, $weekly, $measurements, $tests, $games, $wellness, $evaluation, $availability
  @author Abdullah Tallat <tallata363@gmail.com>
--}}
@php
  use App\Support\Charts;
  $att = config('ams.attendance');
  $rate = $attendance['rate'];
  $rateColor = $rate === null ? '#94A3B8' : ($rate >= 85 ? '#10B981' : ($rate >= 65 ? '#F59E0B' : '#EF4444'));
  $m = $measurements['current'];
@endphp

{{-- مؤشرات سريعة --}}
<div class="grid g4">
  <div class="card kpi accent"><b>{{ $rate !== null ? $rate . '%' : '—' }}</b><span>نسبة الحضور</span></div>
  <div class="card kpi"><b>{{ $attendance['counts']['P'] + $attendance['counts']['L'] }}<small class="muted"> يوم</small></b><span>أيام الحضور · غياب {{ $attendance['counts']['A'] }}</span></div>
  <div class="card kpi"><b>{{ $games['count'] }}</b><span>مباريات {{ $games['rating'] ? '· تقييم ' . $games['rating'] : '' }}</span></div>
  <div class="card kpi"><b>{{ $player->package_total ? $player->package_left : '—' }}</b><span>{{ $player->package_total ? 'حصة متبقية من ' . $player->package_total : 'بدون باقة' }}</span></div>
</div>

<div class="grid g-main">
  {{-- الحضور --}}
  <div class="card">
    <div class="row between"><h2>الحضور الأسبوعي</h2><span class="muted">آخر 8 أسابيع</span></div>
    {!! Charts::bars(array_map(fn ($w) => [$w[0], $w[1] ?? 0], $weekly), 100, $rateColor, '%') !!}
  </div>
  <div class="card">
    <h2>توزيع الحضور</h2>
    {!! Charts::donut(array_map(fn ($k, $a) => [$a['label'], $attendance['counts'][$k], $a['color']], array_keys($att), $att), $rate !== null ? $rate . '%' : '—', 'الالتزام') !!}
    <div class="legend">@foreach($att as $k => $a)<span><i class="dot" style="--c:{{ $a['color'] }}"></i>{{ $a['label'] }} {{ $attendance['counts'][$k] }}</span>@endforeach</div>
    @if($attendance['absences'] >= config('ams.alerts.consecutive_absences'))
      <div class="alert mt" style="--c:var(--red)">⚠️ غياب متتالي {{ $attendance['absences'] }} أيام</div>
    @endif
  </div>
</div>

{{-- آخر قياسين --}}
<div class="card">
  <div class="row between">
    <h2>📏 آخر قياسين للجسم</h2>
    @if($m)<span class="muted">{{ $measurements['previous'] ? 'الفارق بين القياسين: ' . $measurements['days_between'] . ' يوم' : 'قياس واحد فقط حتى الآن' }}</span>@endif
  </div>
  @if($m)
    <div class="scroll">
      <table>
        <thead><tr><th>القياس</th><th>{{ $measurements['previous'] ? $measurements['previous']->measured_at->format('Y/m/d') : 'السابق' }}</th><th>{{ $m->measured_at->format('Y/m/d') }} (الأحدث)</th><th>التغير</th></tr></thead>
        <tbody>
        @foreach($measurements['rows'] as $r)
          <tr>
            <td><b>{{ $r['label'] }}</b></td>
            <td class="num">{{ $r['prev'] !== null ? Charts::num((float) $r['prev']) . ' ' . $r['unit'] : '—' }}</td>
            <td class="num"><b>{{ $r['cur'] !== null ? Charts::num((float) $r['cur']) . ' ' . $r['unit'] : '—' }}</b></td>
            <td>
              @if($r['delta'] === null) <span class="muted">—</span>
              @elseif($r['delta'] == 0) <span class="muted">ثابت</span>
              @else <span class="delta {{ $r['good'] === null ? '' : ($r['good'] ? 'tx-up' : 'tx-down') }}">{{ $r['delta'] > 0 ? '▲ +' : '▼ ' }}{{ Charts::num($r['delta']) }}</span>
              @endif
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="empty">لم تُسجل قياسات بعد</div>
  @endif
</div>

{{-- الاختبارات البدنية --}}
<div class="card mt">
  <h2>🏋️ تطور الاختبارات البدنية</h2>
  @if(count($tests))
    <div class="scroll">
      <table>
        <thead><tr><th>الاختبار</th><th>الأول</th><th>السابق</th><th>الأحدث</th><th>التطور</th><th>مرات</th></tr></thead>
        <tbody>
        @foreach($tests as $t)
          <tr>
            <td><b>{{ $t['name'] }}</b> <span class="muted">({{ $t['unit'] }})</span></td>
            <td class="num">{{ Charts::num($t['first']) }}</td>
            <td class="num">{{ $t['prev'] !== null ? Charts::num($t['prev']) : '—' }}</td>
            <td class="num"><b>{{ Charts::num($t['latest']) }}</b></td>
            <td>
              @if($t['change_pct'] === null)<span class="muted">—</span>
              @else<span class="badge {{ $t['improved'] === null ? '' : ($t['improved'] ? 'up' : 'down') }}">{{ $t['change_pct'] > 0 ? '+' : '' }}{{ $t['change_pct'] }}%</span>@endif
            </td>
            <td class="num">{{ $t['count'] }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
    @php $charted = collect($tests)->filter(fn ($t) => count($t['history']) > 1)->take(4); @endphp
    @if($charted->isNotEmpty())
      <div class="grid g2 mt" style="margin-bottom:0">
        @foreach($charted as $t)
          <div><h3>{{ $t['name'] }} ({{ $t['unit'] }}) {!! $t['dir'] === -1 ? '<span class="muted">· الأقل أفضل</span>' : '' !!}</h3>{!! Charts::line($t['history'], $player->sport_color, $t['unit'], 160) !!}</div>
        @endforeach
      </div>
    @endif
  @else
    <div class="empty">لم تُسجل اختبارات بعد</div>
  @endif
</div>

{{-- أرقام اللعبة --}}
<div class="card mt">
  <div class="row between"><h2>⚽ أرقامه في اللعبة</h2><span class="badge" style="color:{{ $player->sport_color }}">{{ $player->sport_label }}</span></div>
  @if($games['count'])
    <div class="grid g4" style="margin-bottom:10px">
      @foreach($games['totals'] as $t)
        <div class="mini"><span class="muted">{{ $t['label'] }}</span><b>{{ Charts::num((float) $t['value']) }}</b>
          @if($t['perGame'] !== null)<span class="muted">{{ Charts::num($t['perGame']) }} / مباراة</span>@else<span class="muted">{{ ['avg' => 'متوسط', 'max' => 'أفضل رقم', 'min' => 'أفضل زمن'][$t['agg']] ?? '' }}</span>@endif</div>
      @endforeach
      <div class="mini"><span class="muted">النتائج</span><b>{{ $games['wins'] }}ف · {{ $games['draws'] }}ت · {{ $games['losses'] }}خ</b><span class="muted">{{ $games['minutes'] }} دقيقة لعب</span></div>
      @if(array_sum($games['medals']))<div class="mini"><span class="muted">الميداليات</span><b>🥇{{ $games['medals']['gold'] }} 🥈{{ $games['medals']['silver'] }} 🥉{{ $games['medals']['bronze'] }}</b></div>@endif
    </div>
    @if(count($games['rating_series']) > 1)<h3>تقييم المدرب في المباريات</h3>{!! Charts::line($games['rating_series'], '#F59E0B', '', 150) !!}@endif
  @else
    <div class="empty">لم تُسجل مباريات بعد</div>
  @endif
</div>

{{-- مواعيد اللاعب + الجاهزية + آخر تقييم --}}
<div class="grid g3 mt">
  <div class="card">
    <h2>🕒 مواعيد حضوره</h2>
    @forelse($availability as $a)
      <div class="item"><b style="min-width:70px">{{ $a->weekday_label }}</b><span class="grow num">{{ $a->start_short }}{{ $a->end_short ? ' - ' . $a->end_short : '' }}</span>@if($a->note)<span class="muted">{{ $a->note }}</span>@endif</div>
    @empty
      <div class="empty">لم يحدد مواعيد بعد</div>
    @endforelse
  </div>
  <div class="card">
    <h2>💤 الجاهزية (آخر 14 يوم)</h2>
    @if($wellness['readiness'] !== null)
      {!! Charts::ring($wellness['readiness'], $wellness['readiness'] >= 70 ? '#10B981' : ($wellness['readiness'] >= 45 ? '#F59E0B' : '#EF4444'), 'جاهزية') !!}
      <div class="row mt muted" style="justify-content:center">
        <span>نوم {{ $wellness['sleep'] ?? '—' }}س</span><span>إرهاق {{ $wellness['fatigue'] ?? '—' }}/5</span><span>ألم {{ $wellness['soreness'] ?? '—' }}/5</span>
      </div>
    @else
      <div class="empty">لا توجد بيانات جاهزية</div>
    @endif
  </div>
  <div class="card">
    <h2>📝 آخر تقييم للمدرب</h2>
    @if($evaluation)
      <div class="row between"><b>{{ $evaluation->title }}</b>@if($evaluation->rating)<span class="badge up">{{ $evaluation->rating }}/10</span>@endif</div>
      <div class="muted">{{ $evaluation->evaluated_at->format('Y/m/d') }}</div>
      @if($evaluation->strengths)<p style="margin-top:8px"><b class="tx-up">+</b> {{ $evaluation->strengths }}</p>@endif
      @if($evaluation->improvements)<p style="margin-top:6px"><b class="tx-down">–</b> {{ $evaluation->improvements }}</p>@endif
      @if($evaluation->next_focus)<p style="margin-top:6px"><b>🎯</b> {{ $evaluation->next_focus }}</p>@endif
    @else
      <div class="empty">لا توجد تقييمات</div>
    @endif
  </div>
</div>
