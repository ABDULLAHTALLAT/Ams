@extends('layouts.app')
{{-- تقرير اللاعب القابل للطباعة / حفظ PDF (مشترك بين الأدمن واللاعب) | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'تقرير ' . $player->name)
@section('content')
@php
  use App\Support\Charts;
  $att = config('ams.attendance');
  $rate = $attendance['rate'];
  $cur = $measurements['current'];
  $improved = collect($tests)->where('improved', true);
  $declined = collect($tests)->where('improved', false);
  $best = $improved->sortByDesc(fn ($t) => abs($t['change_pct']))->first();
  $period = ($from || $to)
      ? 'الفترة: ' . ($from ? $from->format('Y/m/d') : 'البداية') . ' → ' . ($to ? $to->format('Y/m/d') : 'اليوم')
      : 'كل الفترات';
@endphp

{{-- شريط التحكم (لا يُطبع) --}}
<div class="rbar noprint">
  <a class="btn" href="{{ $backUrl }}">→ رجوع</a>
  <form method="get" class="row">
    <input type="date" name="from" value="{{ $from?->toDateString() }}" style="width:auto;margin:0" title="من">
    <input type="date" name="to" value="{{ $to?->toDateString() }}" style="width:auto;margin:0" title="إلى">
    <button class="btn">تطبيق الفترة</button>
    @if($from || $to)<a class="btn" href="{{ url()->current() }}">مسح</a>@endif
  </form>
  <button type="button" class="btn pri" data-print>@include('partials.icon', ['n' => 'print']) طباعة / حفظ PDF</button>
</div>

<article class="report">
  <header class="rhead">
    <div>
      <div class="t">{{ config('ams.coach_name') }}</div>
      <div class="muted">{{ config('ams.coach_title') }}</div>
    </div>
    <div class="muted" style="text-align:end"><b style="font-size:15px;color:#101828">تقرير أداء اللاعب</b><br>{{ now()->translatedFormat('j F Y') }}<br>{{ $period }}</div>
  </header>

  <section class="rplayer">
    @include('partials.avatar', ['p' => $player, 'size' => 'lg'])
    <div class="grow">
      <div style="font-size:21px;font-weight:800">{{ $player->name }}</div>
      <div class="muted">{{ $player->name_en }}</div>
      <div class="row" style="margin-top:6px">
        <span class="badge" style="color:{{ $player->sport_color }}">{{ $player->sport_label }}</span>
        <span class="badge">{{ $player->level_label }}</span>
        @if($player->age)<span class="badge">العمر {{ $player->age }} سنة</span>@endif
        @if($player->position)<span class="badge">{{ $player->position }}</span>@endif
        <span class="badge">{{ $player->code }}</span>
      </div>
    </div>
  </section>

  <div class="rkpis">
    <div><b style="color:{{ $rate === null ? '#98a2b3' : ($rate >= 85 ? '#10B981' : ($rate >= 65 ? '#F59E0B' : '#EF4444')) }}">{{ $rate !== null ? $rate . '%' : '—' }}</b><span>نسبة الحضور</span></div>
    <div><b>{{ $attendance['counts']['P'] + $attendance['counts']['L'] }}</b><span>أيام الحضور</span></div>
    <div><b>{{ $games['count'] }}</b><span>مباريات / بطولات</span></div>
    <div><b>{{ $wellness['readiness'] !== null ? $wellness['readiness'] . '%' : '—' }}</b><span>متوسط الجاهزية</span></div>
  </div>

  {{-- ملخص تلقائي --}}
  <h2>الملخص التنفيذي</h2>
  <ul style="padding-inline-start:20px;line-height:2">
    @if($rate !== null)<li>الالتزام بالحضور <b>{{ $rate }}%</b> ({{ $attendance['counts']['P'] + $attendance['counts']['L'] }} حضور، {{ $attendance['counts']['A'] }} غياب).</li>@endif
    @if($best)<li>أكبر تحسن في اختبار <b>{{ $best['name'] }}</b>: من {{ Charts::num($best['first']) }} إلى {{ Charts::num($best['latest']) }} {{ $best['unit'] }} ({{ $best['change_pct'] > 0 ? '+' : '' }}{{ $best['change_pct'] }}%).</li>@endif
    @if(count($tests))<li>{{ $improved->count() }} اختبار تحسّن{{ $declined->count() ? ' و' . $declined->count() . ' تراجع' : '' }} من إجمالي {{ count($tests) }}.</li>@endif
    @if($cur && $measurements['previous'])
      @php $w = collect($measurements['rows'])->firstWhere('key', 'weight'); $bf = collect($measurements['rows'])->firstWhere('key', 'body_fat'); @endphp
      @if($w && $w['delta'] !== null)<li>الوزن {{ $w['delta'] == 0 ? 'ثابت' : ($w['delta'] > 0 ? 'زاد' : 'نقص') . ' ' . Charts::num(abs($w['delta'])) . ' كجم' }} بين آخر قياسين.</li>@endif
      @if($bf && $bf['delta'] !== null && $bf['delta'] != 0)<li>نسبة الدهون {{ $bf['delta'] < 0 ? 'انخفضت' : 'ارتفعت' }} {{ Charts::num(abs($bf['delta'])) }}%.</li>@endif
    @endif
    @if($games['count'])<li>لعب {{ $games['count'] }} مباراة{{ $games['rating'] ? ' بمتوسط تقييم ' . $games['rating'] . '/10' : '' }}{{ array_sum($games['medals']) ? ' وحصد ' . array_sum($games['medals']) . ' ميدالية' : '' }}.</li>@endif
    @if($rate === null && !count($tests) && !$cur && !$games['count'])<li class="muted">لا توجد بيانات كافية بعد.</li>@endif
  </ul>

  {{-- الحضور --}}
  <h2>الحضور والالتزام</h2>
  <div class="grid g2" style="margin-bottom:8px">
    <div>
      <table>
        <thead><tr>@foreach($att as $a)<th>{{ $a['label'] }}</th>@endforeach</tr></thead>
        <tbody><tr>@foreach($att as $k => $a)<td class="num"><b>{{ $attendance['counts'][$k] }}</b></td>@endforeach</tr></tbody>
      </table>
      <div class="row" style="justify-content:center;margin-top:10px">{!! Charts::ring($rate, '#10B981', 'الحضور', 110) !!}</div>
    </div>
    <div><h3>الحضور الأسبوعي (8 أسابيع)</h3>{!! Charts::bars(array_map(fn ($w) => [$w[0], $w[1] ?? 0], $weekly), 100, '#10B981', '%', 170) !!}</div>
  </div>

  {{-- القياسات --}}
  <h2>القياسات الجسمية (آخر قياسين)</h2>
  @if($cur)
    <table>
      <thead><tr><th>القياس</th><th>{{ $measurements['previous']?->measured_at->format('Y/m/d') ?? 'السابق' }}</th><th>{{ $cur->measured_at->format('Y/m/d') }}</th><th>التغير</th></tr></thead>
      <tbody>@foreach($measurements['rows'] as $r)
        <tr><td><b>{{ $r['label'] }}</b></td>
          <td class="num">{{ $r['prev'] !== null ? Charts::num((float) $r['prev']) : '—' }}</td>
          <td class="num"><b>{{ $r['cur'] !== null ? Charts::num((float) $r['cur']) : '—' }}</b> <span class="muted">{{ $r['unit'] }}</span></td>
          <td>@if($r['delta'] === null)—@elseif($r['delta'] == 0)ثابت@else<span class="delta {{ $r['good'] === null ? '' : ($r['good'] ? 'tx-up' : 'tx-down') }}">{{ $r['delta'] > 0 ? '▲ +' : '▼ ' }}{{ Charts::num($r['delta']) }}</span>@endif</td></tr>
      @endforeach</tbody>
    </table>
    @if(count($measureSeries['weight']) > 1 || count($measureSeries['body_fat']) > 1)
      <div class="grid g2 mt" style="margin-bottom:0">
        @if(count($measureSeries['weight']) > 1)<div><h3>تطور الوزن (كجم)</h3>{!! Charts::line($measureSeries['weight'], '#38BDF8', 'كجم', 150) !!}</div>@endif
        @if(count($measureSeries['body_fat']) > 1)<div><h3>تطور نسبة الدهون (%)</h3>{!! Charts::line($measureSeries['body_fat'], '#F59E0B', '%', 150) !!}</div>@endif
      </div>
    @endif
  @else
    <div class="empty">لا توجد قياسات مسجلة</div>
  @endif

  {{-- الاختبارات --}}
  <h2>تطور اللياقة البدنية</h2>
  @if(count($tests))
    <table>
      <thead><tr><th>الاختبار</th><th>الأول</th><th>الأحدث</th><th>التطور</th><th>آخر اختبار</th></tr></thead>
      <tbody>@foreach($tests as $t)
        <tr><td><b>{{ $t['name'] }}</b> <span class="muted">({{ $t['unit'] }})</span></td>
          <td class="num">{{ Charts::num($t['first']) }}</td><td class="num"><b>{{ Charts::num($t['latest']) }}</b></td>
          <td>@if($t['change_pct'] === null)—@else<span class="badge {{ $t['improved'] === null ? '' : ($t['improved'] ? 'up' : 'down') }}">{{ $t['change_pct'] > 0 ? '+' : '' }}{{ $t['change_pct'] }}%</span>@endif</td>
          <td class="num muted">{{ $t['latest_at']->format('Y/m/d') }}</td></tr>
      @endforeach</tbody>
    </table>
    @php $charted = collect($tests)->filter(fn ($t) => count($t['history']) > 1)->take(4); @endphp
    @if($charted->isNotEmpty())
      <div class="grid g2 mt" style="margin-bottom:0">
        @foreach($charted as $t)<div><h3>{{ $t['name'] }} ({{ $t['unit'] }}){{ $t['dir'] === -1 ? ' · الأقل أفضل' : '' }}</h3>{!! Charts::line($t['history'], $player->sport_color, $t['unit'], 150) !!}</div>@endforeach
      </div>
    @endif
  @else
    <div class="empty">لا توجد اختبارات مسجلة</div>
  @endif

  {{-- أرقام اللعبة --}}
  <h2>الأرقام في اللعبة — {{ $player->sport_label }}</h2>
  @if($games['count'])
    <div class="rkpis" style="grid-template-columns:repeat(auto-fit,minmax(120px,1fr))">
      @foreach($games['totals'] as $t)<div><b>{{ Charts::num((float) $t['value']) }}</b><span>{{ $t['label'] }}</span></div>@endforeach
      <div><b>{{ $games['wins'] }}-{{ $games['draws'] }}-{{ $games['losses'] }}</b><span>فوز-تعادل-خسارة</span></div>
    </div>
    <div class="scroll mt"><table>
      <thead><tr><th>التاريخ</th><th>البطولة / المنافس</th><th>النتيجة</th><th>تقييم</th></tr></thead>
      <tbody>@foreach($games['games']->take(8) as $g)
        <tr><td class="num">{{ $g->played_at->format('Y/m/d') }}</td><td class="wrap">{{ $g->competition ?: '—' }} {{ $g->opponent ? '× ' . $g->opponent : '' }}{{ $g->medal ? ' · ' . $g->medal_label : '' }}</td><td>{{ $g->result_label }} {{ $g->score }}</td><td class="num">{{ $g->rating ?? '—' }}</td></tr>
      @endforeach</tbody>
    </table></div>
    @if(count($games['rating_series']) > 1)<h3 class="mt">تقييم المدرب</h3>{!! Charts::line($games['rating_series'], '#F59E0B', '', 140) !!}@endif
  @else
    <div class="empty">لا توجد مباريات مسجلة</div>
  @endif

  {{-- التقييم --}}
  @if($evaluations->isNotEmpty())
    <h2>تقييم المدرب</h2>
    @foreach($evaluations as $e)
      <div class="note">
        <b>{{ $e->title }}</b> · <span class="muted">{{ $e->evaluated_at->format('Y/m/d') }}</span>{{ $e->rating ? ' · ' . $e->rating . '/10' : '' }}
        @if($e->strengths)<div><b style="color:#10B981">نقاط القوة:</b> {{ $e->strengths }}</div>@endif
        @if($e->improvements)<div><b style="color:#EF4444">للتطوير:</b> {{ $e->improvements }}</div>@endif
        @if($e->next_focus)<div><b>🎯 تركيز المرحلة القادمة:</b> {{ $e->next_focus }}</div>@endif
      </div>
    @endforeach
  @endif

  {{-- المواعيد --}}
  @if($availability->isNotEmpty())
    <h2>مواعيد التدريب</h2>
    <div class="row">@foreach($availability as $a)<span class="badge">{{ $a->weekday_label }} {{ $a->start_short }}{{ $a->end_short ? '-' . $a->end_short : '' }}</span>@endforeach</div>
  @endif

  <footer class="sign"><span>{{ config('ams.coach_name') }} · {{ config('ams.coach_title') }}</span><span>توقيع المدرب: ______________</span></footer>
</article>
@endsection
