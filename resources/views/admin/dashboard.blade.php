@extends('layouts.app')
{{-- داشبورد الأدمن | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'الرئيسية')
@section('content')
@php
  use App\Support\Charts;
  $att = config('ams.attendance');
  $segments = [];
  foreach ($att as $k => $a) { $segments[] = [$a['label'], $todayCounts[$k] ?? 0, $a['color']]; }
  $weeklyBars = array_map(fn ($w) => [$w[0], $w[1] ?? 0], $weekly);
@endphp

<div class="banner" style="--img:url('{{ config('ams.images.banner') }}')">
  <div>
    <h1>أهلاً يا كابتن 👋</h1>
    <div class="sub">{{ now()->translatedFormat('l j F Y') }} · {{ $kpi['players'] }} لاعب تحت إشرافك</div>
  </div>
  <div class="row">
    <a class="btn pri" href="{{ route('admin.attendance.index') }}">@include('partials.icon', ['n' => 'check']) سجّل حضور اليوم</a>
    <a class="btn" href="{{ route('admin.players.create') }}">@include('partials.icon', ['n' => 'plus']) لاعب جديد</a>
  </div>
</div>

<div class="grid g4">
  <div class="card kpi accent"><b>{{ $kpi['players'] }}</b><span>إجمالي اللاعبين ({{ $kpi['active'] }} نشط)</span></div>
  <div class="card kpi"><b>{{ $kpi['recorded'] }}<small class="muted"> / {{ $kpi['recorded'] + $kpi['pending'] }}</small></b><span>حضور اليوم المسجل</span></div>
  <div class="card kpi"><b>{{ $kpi['rate'] !== null ? $kpi['rate'] . '%' : '—' }}</b><span>نسبة الحضور (آخر 30 يوم)</span></div>
  <div class="card kpi"><b style="color:{{ $kpi['injured'] ? 'var(--red)' : 'inherit' }}">{{ $kpi['injured'] }}</b><span>لاعبين مصابين</span></div>
</div>

<div class="grid g-main">
  <div class="card">
    <div class="row between"><h2>نسبة الحضور الأسبوعية (كل اللاعبين)</h2><span class="muted">آخر 8 أسابيع</span></div>
    {!! Charts::bars($weeklyBars, 100, '#10B981', '%') !!}
  </div>
  <div class="card">
    <h2>حضور اليوم</h2>
    {!! Charts::donut($segments, (string) $kpi['recorded'], 'تم تسجيله') !!}
    <div class="legend">
      @foreach($att as $k => $a)<span><i class="dot" style="--c:{{ $a['color'] }}"></i>{{ $a['label'] }} {{ $todayCounts[$k] ?? 0 }}</span>@endforeach
    </div>
    @if($kpi['pending'])<p class="muted" style="text-align:center;margin-top:10px">باقي {{ $kpi['pending'] }} لاعب بدون تسجيل</p>@endif
  </div>
</div>

<div class="grid g3">
  <div class="card">
    <h2>⚠️ تنبيهات تحتاج متابعة</h2>
    @forelse($alerts as $a)
      <a class="alert" href="{{ route('admin.players.show', $a['player']) }}" style="--c:{{ $a['type'] === 'absence' ? 'var(--red)' : ($a['type'] === 'injury' ? 'var(--vio)' : 'var(--gold)') }}">
        @include('partials.avatar', ['p' => $a['player'], 'size' => 'sm'])
        <span class="grow"><b>{{ $a['player']->name }}</b><div class="muted">{{ $a['text'] }}</div></span>
      </a>
    @empty
      <div class="empty">لا توجد تنبيهات 🎉</div>
    @endforelse
  </div>

  <div class="card">
    <h2>🕒 المتوقع حضورهم النهاردة</h2>
    @forelse($expected as $e)
      <a class="item" href="{{ route('admin.players.show', $e->player) }}">
        @include('partials.avatar', ['p' => $e->player, 'size' => 'sm'])
        <span class="grow"><span class="nm">{{ $e->player->name }}</span><div class="muted">{{ $e->start_short }}{{ $e->end_short ? ' - ' . $e->end_short : '' }}</div></span>
        @if($e->today_status)
          <span class="badge" style="color:{{ $att[$e->today_status]['color'] }}">{{ $att[$e->today_status]['label'] }}</span>
        @else
          <span class="badge">لم يُسجّل</span>
        @endif
      </a>
    @empty
      <div class="empty">لا أحد حدد موعد النهاردة</div>
    @endforelse
  </div>

  <div class="card">
    <h2>🏅 الأعلى التزاماً (30 يوم)</h2>
    @forelse($leaders as $l)
      <a class="item" href="{{ route('admin.players.show', $l['player']) }}">
        @include('partials.avatar', ['p' => $l['player'], 'size' => 'sm'])
        <span class="grow"><span class="nm">{{ $l['player']->name }}</span>
          <div class="bar"><i style="width:{{ $l['rate'] }}%"></i></div></span>
        <b class="num">{{ $l['rate'] }}%</b>
      </a>
    @empty
      <div class="empty">لا توجد بيانات حضور بعد</div>
    @endforelse
  </div>
</div>

<div class="grid g3">
  <div class="card">
    <h2>📏 آخر القياسات المسجلة</h2>
    @forelse($recentMeasurements as $m)
      <a class="item" href="{{ route('admin.players.show', [$m->player, 'tab' => 'measurements']) }}">
        <span class="grow"><span class="nm">{{ $m->player?->name }}</span>
          <div class="muted">{{ $m->measured_at->format('Y/m/d') }}{{ $m->weight ? ' · ' . $m->weight . ' كجم' : '' }}{{ $m->body_fat ? ' · دهون ' . $m->body_fat . '%' : '' }}</div></span>
      </a>
    @empty
      <div class="empty">لا توجد قياسات</div>
    @endforelse
  </div>

  <div class="card">
    <h2>⚽ آخر المباريات</h2>
    @forelse($recentGames as $g)
      <a class="item" href="{{ route('admin.players.show', [$g->player, 'tab' => 'games']) }}">
        <span class="grow"><span class="nm">{{ $g->player?->name }}</span>
          <div class="muted">{{ $g->played_at->format('Y/m/d') }} · {{ $g->competition ?: ($g->opponent ?: 'مباراة') }}</div></span>
        @if($g->result)<span class="badge {{ ['win' => 'up', 'loss' => 'down', 'draw' => 'gold'][$g->result] ?? '' }}">{{ $g->result_label }}</span>@endif
      </a>
    @empty
      <div class="empty">لا توجد مباريات</div>
    @endforelse
  </div>

  <div class="card">
    <h2>🎂 أعياد ميلاد الشهر</h2>
    @forelse($birthdays as $p)
      <a class="item" href="{{ route('admin.players.show', $p) }}">
        @include('partials.avatar', ['p' => $p, 'size' => 'sm'])
        <span class="grow"><span class="nm">{{ $p->name }}</span><div class="muted">يوم {{ $p->birth_date->day }} · يكمل {{ now()->year - $p->birth_date->year }} سنة</div></span>
      </a>
    @empty
      <div class="empty">لا توجد أعياد ميلاد هذا الشهر</div>
    @endforelse
  </div>
</div>
@endsection
