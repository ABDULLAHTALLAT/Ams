@extends('layouts.app')
{{-- داشبورد اللاعب الفردي (للأدمن): كل البيانات بتتضاف من هنا | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', $player->name)
@section('content')
@php
  use App\Support\Charts;
  $tabs = ['overview' => 'نظرة عامة', 'attendance' => 'الحضور', 'measurements' => 'القياسات', 'tests' => 'الاختبارات', 'games' => 'أرقام اللعبة', 'evaluations' => 'التقييمات'];
  $attCfg = config('ams.attendance');
@endphp

<div class="card" style="border-top:3px solid {{ $player->sport_color }};margin-bottom:14px">
  <div class="row between">
    <div class="row" style="flex-wrap:nowrap">
      @include('partials.avatar', ['p' => $player, 'size' => 'lg'])
      <div>
        <h1>{{ $player->name }}</h1>
        <div class="muted">{{ $player->name_en }} · {{ $player->code }}{{ $player->jersey_number !== null ? ' · قميص #' . $player->jersey_number : '' }}</div>
        <div class="row" style="margin-top:6px">
          <span class="badge" style="color:{{ $player->sport_color }}">{{ $player->sport_label }}</span>
          <span class="badge">{{ $player->level_label }}</span>
          <span class="badge">{{ $player->training_label }}</span>
          @if($player->age)<span class="badge">{{ $player->age }} سنة</span>@endif
          @if($player->position)<span class="badge">{{ $player->position }}</span>@endif
          <span class="badge {{ $player->status_class }}">{{ $player->status_label }}</span>
        </div>
      </div>
    </div>
    <div class="row">
      <a class="btn pri" href="{{ route('admin.players.report', $player) }}">@include('partials.icon', ['n' => 'file']) تقرير اللاعب</a>
      <a class="btn" href="{{ route('admin.players.edit', $player) }}">تعديل</a>
    </div>
  </div>
  @if($player->medical_notes || $player->goals || $player->phone)
    <div class="grid g3 mt" style="margin-bottom:0">
      @if($player->medical_notes)<div class="mini"><span class="muted">🩺 ملاحظات طبية</span><div>{{ $player->medical_notes }}</div></div>@endif
      @if($player->goals)<div class="mini"><span class="muted">🎯 الأهداف</span><div>{{ $player->goals }}</div></div>@endif
      <div class="mini"><span class="muted">📞 التواصل</span><div dir="ltr" style="text-align:start">{{ $player->phone ?: '—' }}</div><div class="muted">ولي الأمر: <span dir="ltr">{{ $player->parent_phone ?: '—' }}</span></div>
        <div class="muted">الدخول: {{ $player->user ? $player->user->email . ($player->user->is_active ? '' : ' (موقوف)') : 'لا يوجد حساب' }}</div></div>
    </div>
  @endif
</div>

<div class="tabs">
  @foreach($tabs as $k => $label)<a href="{{ route('admin.players.show', [$player, 'tab' => $k]) }}" class="{{ $tab === $k ? 'on' : '' }}">{{ $label }}</a>@endforeach
</div>

@switch($tab)

{{-- ===================== الحضور ===================== --}}
@case('attendance')
  <div class="grid g-main">
    <div class="card">
      <h2>سجل الحضور (آخر 60 يوم مسجل)</h2>
      <div class="scroll"><table>
        <thead><tr><th>التاريخ</th><th>الحالة</th><th>دخول</th><th>خروج</th><th>ملاحظة</th><th></th></tr></thead>
        <tbody>
        @forelse($attendances as $a)
          <tr>
            <td class="num">{{ $a->date->format('Y/m/d') }} <span class="muted">{{ config('ams.weekdays.' . $a->date->dayOfWeek) }}</span></td>
            <td><span class="badge" style="color:{{ $a->status_color }}">{{ $a->status_label }}</span></td>
            <td class="num">{{ $a->check_in ? substr($a->check_in, 0, 5) : '—' }}</td>
            <td class="num">{{ $a->check_out ? substr($a->check_out, 0, 5) : '—' }}</td>
            <td class="wrap">{{ $a->note }}</td>
            <td><form method="post" action="{{ route('admin.attendance.destroy', $a) }}" data-confirm="حذف السجل؟">@csrf @method('DELETE')<button class="btn sm danger">حذف</button></form></td>
          </tr>
        @empty
          <tr><td colspan="6" class="empty">لا يوجد سجل حضور</td></tr>
        @endforelse
        </tbody></table></div>
    </div>
    <div class="card">
      <h2>تسجيل / تعديل حضور يوم</h2>
      <form method="post" action="{{ route('admin.players.attendance.store', $player) }}">@csrf
        <div class="fields keep2">
          <div class="wide"><label>التاريخ</label><input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required></div>
          <div class="wide"><label>الحالة</label>
            <select name="status">@foreach($attCfg as $k => $a)<option value="{{ $k }}">{{ $a['label'] }}</option>@endforeach</select></div>
          <div><label>دخول</label><input type="time" name="check_in"></div>
          <div><label>خروج</label><input type="time" name="check_out"></div>
          <div class="wide"><label>ملاحظة</label><input name="note" maxlength="200"></div>
        </div>
        <button class="btn pri block mt">حفظ</button>
      </form>
    </div>
  </div>
  @break

{{-- ===================== القياسات ===================== --}}
@case('measurements')
  <div class="card" style="margin-bottom:14px">
    <h2>➕ إضافة قياسات جديدة</h2>
    <form method="post" action="{{ route('admin.players.measurements.store', $player) }}">@csrf
      <div class="fields f4 keep2">
        <div class="wide"><label>تاريخ القياس *</label><input type="date" name="measured_at" value="{{ old('measured_at', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required></div>
        @foreach(config('ams.measurements') as $k => [$label, $unit, $dir])
          <div><label>{{ $label }} ({{ $unit }})</label><input type="number" step="0.1" min="0" name="{{ $k }}" value="{{ old($k) }}" inputmode="decimal"></div>
        @endforeach
        <div class="wide"><label>ملاحظة</label><input name="note" value="{{ old('note') }}" maxlength="200"></div>
      </div>
      <div class="hint">املأ المتاح فقط. لو سجلت قياس في نفس اليوم هيتحدّث. مؤشر BMI بيتحسب تلقائياً من الطول والوزن.</div>
      <button class="btn pri mt">حفظ القياسات</button>
    </form>
  </div>

  @if($measurements['current'])
    <div class="card" style="margin-bottom:14px">
      <h2>آخر قياسين</h2>
      <div class="scroll"><table>
        <thead><tr><th>القياس</th><th>{{ $measurements['previous']?->measured_at->format('Y/m/d') ?? 'السابق' }}</th><th>{{ $measurements['current']->measured_at->format('Y/m/d') }}</th><th>التغير</th></tr></thead>
        <tbody>@foreach($measurements['rows'] as $r)
          <tr><td><b>{{ $r['label'] }}</b></td>
            <td class="num">{{ $r['prev'] !== null ? Charts::num((float) $r['prev']) : '—' }}</td>
            <td class="num"><b>{{ $r['cur'] !== null ? Charts::num((float) $r['cur']) : '—' }}</b> <span class="muted">{{ $r['unit'] }}</span></td>
            <td>@if($r['delta'] === null)<span class="muted">—</span>@elseif($r['delta'] == 0)<span class="muted">ثابت</span>@else<span class="delta {{ $r['good'] === null ? '' : ($r['good'] ? 'tx-up' : 'tx-down') }}">{{ $r['delta'] > 0 ? '▲ +' : '▼ ' }}{{ Charts::num($r['delta']) }}</span>@endif</td></tr>
        @endforeach</tbody></table></div>
    </div>
  @endif

  <div class="card">
    <h2>كل القياسات</h2>
    <div class="scroll"><table>
      <thead><tr><th>التاريخ</th>@foreach(config('ams.measurements') as [$label])<th>{{ $label }}</th>@endforeach<th>BMI</th><th></th></tr></thead>
      <tbody>
      @forelse($measureList as $m)
        <tr><td class="num">{{ $m->measured_at->format('Y/m/d') }}</td>
          @foreach(array_keys(config('ams.measurements')) as $k)<td class="num">{{ $m->{$k} !== null ? Charts::num((float) $m->{$k}) : '—' }}</td>@endforeach
          <td class="num">{{ $m->bmi ?? '—' }}</td>
          <td><form method="post" action="{{ route('admin.measurements.destroy', $m) }}" data-confirm="حذف هذا القياس؟">@csrf @method('DELETE')<button class="btn sm danger">حذف</button></form></td></tr>
      @empty
        <tr><td colspan="13" class="empty">لا توجد قياسات</td></tr>
      @endforelse
      </tbody></table></div>
  </div>
  @break

{{-- ===================== الاختبارات ===================== --}}
@case('tests')
  <div class="card" style="margin-bottom:14px">
    <h2>➕ تسجيل نتائج اختبارات</h2>
    <form method="post" action="{{ route('admin.players.tests.store', $player) }}">@csrf
      <div style="max-width:260px;margin-bottom:12px"><label>تاريخ الاختبار *</label><input type="date" name="tested_at" value="{{ old('tested_at', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required></div>
      @foreach(config('ams.test_categories') as $cat => $catLabel)
        <fieldset style="margin-bottom:10px"><legend>{{ $catLabel }}</legend>
          <div class="fields f4 keep2">
            @foreach(config('ams.tests') as $key => $t)@if($t['cat'] === $cat)
              <div><label>{{ $t['name'] }} ({{ $t['unit'] }}){!! $t['dir'] === -1 ? ' <span class="hint">↓ الأقل أفضل</span>' : '' !!}</label>
                <input type="number" step="any" min="0" name="tests[{{ $key }}]" value="{{ old('tests.' . $key) }}" inputmode="decimal"></div>
            @endif @endforeach
          </div>
        </fieldset>
      @endforeach
      <div class="hint">املأ الاختبارات اللي اتعملت بس. الاختبارات الزمنية بالثواني.</div>
      <button class="btn pri mt">حفظ النتائج</button>
    </form>
  </div>

  <div class="card" style="margin-bottom:14px">
    <h2>تطور الاختبارات</h2>
    @if(count($tests))
      <div class="grid g2" style="margin-bottom:0">
        @foreach($tests as $t)
          <div><div class="row between"><h3>{{ $t['name'] }} ({{ $t['unit'] }})</h3>@if($t['change_pct'] !== null)<span class="badge {{ $t['improved'] === null ? '' : ($t['improved'] ? 'up' : 'down') }}">{{ $t['change_pct'] > 0 ? '+' : '' }}{{ $t['change_pct'] }}%</span>@endif</div>
            {!! Charts::line($t['history'], $player->sport_color, $t['unit'], 150) !!}</div>
        @endforeach
      </div>
    @else
      <div class="empty">لا توجد اختبارات</div>
    @endif
  </div>

  <div class="card">
    <h2>سجل النتائج</h2>
    <div class="scroll"><table>
      <thead><tr><th>التاريخ</th><th>الاختبار</th><th>النتيجة</th><th></th></tr></thead>
      <tbody>
      @forelse($testList as $r)
        <tr><td class="num">{{ $r->tested_at->format('Y/m/d') }}</td><td>{{ $r->definition['name'] }}</td><td class="num"><b>{{ Charts::num($r->value) }}</b> <span class="muted">{{ $r->definition['unit'] }}</span></td>
          <td><form method="post" action="{{ route('admin.tests.destroy', $r) }}" data-confirm="حذف النتيجة؟">@csrf @method('DELETE')<button class="btn sm danger">حذف</button></form></td></tr>
      @empty
        <tr><td colspan="4" class="empty">لا توجد نتائج</td></tr>
      @endforelse
      </tbody></table></div>
  </div>
  @break

{{-- ===================== أرقام اللعبة ===================== --}}
@case('games')
  @php $metricDefs = config("ams.sports.{$player->sport}.metrics", []); @endphp
  <div class="card" style="margin-bottom:14px">
    <h2>➕ تسجيل مباراة / بطولة <span class="badge" style="color:{{ $player->sport_color }}">{{ $player->sport_label }}</span></h2>
    <form method="post" action="{{ route('admin.players.games.store', $player) }}">@csrf
      <div class="fields f4 keep2">
        <div><label>التاريخ *</label><input type="date" name="played_at" value="{{ old('played_at', now()->toDateString()) }}" required></div>
        <div><label>البطولة / الدوري</label><input name="competition" value="{{ old('competition') }}"></div>
        <div><label>المنافس</label><input name="opponent" value="{{ old('opponent') }}"></div>
        <div><label>النتيجة</label><select name="result"><option value="">—</option>@foreach(config('ams.results') as $k => $l)<option value="{{ $k }}" @selected(old('result') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div><label>السكور (مثال 3-1)</label><input name="score" value="{{ old('score') }}" dir="ltr" style="text-align:start"></div>
        <div><label>دقائق اللعب</label><input type="number" name="minutes" min="0" max="600" value="{{ old('minutes') }}"></div>
        <div><label>تقييم المدرب (1-10)</label><input type="number" step="0.1" name="rating" min="1" max="10" value="{{ old('rating') }}"></div>
        <div><label>المركز في البطولة</label><input type="number" name="rank" min="1" value="{{ old('rank') }}"></div>
        <div><label>الميدالية</label><select name="medal"><option value="">بدون</option>@foreach(config('ams.medals') as $k => $l)<option value="{{ $k }}" @selected(old('medal') === $k)>{{ $l }}</option>@endforeach</select></div>
      </div>
      <fieldset style="margin-top:12px"><legend>أرقام {{ $player->sport_label }}</legend>
        <div class="fields f4 keep2">
          @foreach($metricDefs as $k => [$label])
            <div><label>{{ $label }}</label><input type="number" step="any" min="0" name="metrics[{{ $k }}]" value="{{ old('metrics.' . $k) }}" inputmode="decimal"></div>
          @endforeach
        </div>
      </fieldset>
      <div class="fields mt"><div class="wide"><label>ملاحظات</label><input name="notes" value="{{ old('notes') }}" maxlength="300"></div></div>
      <button class="btn pri mt">حفظ</button>
    </form>
  </div>

  <div class="card">
    <h2>سجل المباريات ({{ $games['count'] }})</h2>
    <div class="scroll"><table>
      <thead><tr><th>التاريخ</th><th>البطولة / المنافس</th><th>النتيجة</th><th>دقائق</th><th>تقييم</th><th>أرقامه</th><th></th></tr></thead>
      <tbody>
      @forelse($games['games'] as $g)
        <tr><td class="num">{{ $g->played_at->format('Y/m/d') }}</td>
          <td class="wrap">{{ $g->competition }} {{ $g->opponent ? '× ' . $g->opponent : '' }}{!! $g->medal ? ' <span class="badge gold">' . e($g->medal_label) . '</span>' : '' !!}{{ $g->rank ? ' · مركز ' . $g->rank : '' }}</td>
          <td>@if($g->result)<span class="badge {{ ['win' => 'up', 'loss' => 'down', 'draw' => 'gold'][$g->result] ?? '' }}">{{ $g->result_label }}</span>@endif {{ $g->score }}</td>
          <td class="num">{{ $g->minutes ?? '—' }}</td>
          <td class="num">{{ $g->rating ?? '—' }}</td>
          <td class="wrap">@foreach(($g->metrics ?? []) as $mk => $mv){{ $metricDefs[$mk][0] ?? $mk }}: <b>{{ Charts::num((float) $mv) }}</b>{{ $loop->last ? '' : ' · ' }}@endforeach</td>
          <td><form method="post" action="{{ route('admin.games.destroy', $g) }}" data-confirm="حذف المباراة؟">@csrf @method('DELETE')<button class="btn sm danger">حذف</button></form></td></tr>
      @empty
        <tr><td colspan="7" class="empty">لا توجد مباريات</td></tr>
      @endforelse
      </tbody></table></div>
  </div>
  @break

{{-- ===================== التقييمات ===================== --}}
@case('evaluations')
  <div class="grid g-main">
    <div>
      @forelse($evaluations as $e)
        <div class="card" style="margin-bottom:12px">
          <div class="row between">
            <div><b>{{ $e->title }}</b> <span class="muted">· {{ $e->evaluated_at->format('Y/m/d') }}</span></div>
            <div class="row">@if($e->rating)<span class="badge up">{{ $e->rating }}/10</span>@endif
              <form method="post" action="{{ route('admin.evaluations.destroy', $e) }}" data-confirm="حذف التقييم؟">@csrf @method('DELETE')<button class="btn sm danger">حذف</button></form></div>
          </div>
          @if($e->strengths)<p style="margin-top:8px"><b class="tx-up">نقاط القوة:</b> {{ $e->strengths }}</p>@endif
          @if($e->improvements)<p style="margin-top:6px"><b class="tx-down">للتطوير:</b> {{ $e->improvements }}</p>@endif
          @if($e->next_focus)<p style="margin-top:6px"><b>🎯 تركيز المرحلة القادمة:</b> {{ $e->next_focus }}</p>@endif
        </div>
      @empty
        <div class="card empty">لا توجد تقييمات</div>
      @endforelse
    </div>
    <div class="card">
      <h2>➕ تقييم جديد</h2>
      <form method="post" action="{{ route('admin.players.evaluations.store', $player) }}">@csrf
        <div class="fields keep2">
          <div><label>التاريخ</label><input type="date" name="evaluated_at" value="{{ old('evaluated_at', now()->toDateString()) }}" required></div>
          <div><label>التقييم (1-10)</label><input type="number" name="rating" min="1" max="10" value="{{ old('rating') }}"></div>
          <div class="wide"><label>العنوان *</label><input name="title" value="{{ old('title') }}" placeholder="مثال: تقييم شهر ديسمبر" required></div>
          <div class="wide"><label>نقاط القوة</label><textarea name="strengths">{{ old('strengths') }}</textarea></div>
          <div class="wide"><label>نقاط التطوير</label><textarea name="improvements">{{ old('improvements') }}</textarea></div>
          <div class="wide"><label>تركيز المرحلة القادمة</label><textarea name="next_focus">{{ old('next_focus') }}</textarea></div>
        </div>
        <button class="btn pri block mt">حفظ التقييم</button>
      </form>
    </div>
  </div>
  @break

{{-- ===================== نظرة عامة ===================== --}}
@default
  @include('partials.overview')
@endswitch
@endsection
