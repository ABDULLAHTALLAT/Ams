@extends('layouts.app')
{{-- كشف الحضور اليومي | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'الحضور اليومي')
@section('content')
@php $cfg = config('ams.attendance'); @endphp
<div class="top">
  <div><h1>الحضور والغياب اليومي</h1>
    <div class="sub">{{ $date->translatedFormat('l j F Y') }}{{ $date->isToday() ? ' · النهاردة' : '' }}</div></div>
  <div class="row">
    <a class="btn" href="{{ route('admin.attendance.index', ['date' => $date->copy()->subDay()->toDateString()]) }}">→ اليوم السابق</a>
    <form method="get" class="row"><input type="date" name="date" value="{{ $date->toDateString() }}" style="width:auto;margin:0" onchange="this.form.submit()"></form>
    <a class="btn" href="{{ route('admin.attendance.index', ['date' => $date->copy()->addDay()->toDateString()]) }}">اليوم التالي ←</a>
    <a class="btn" href="{{ route('admin.attendance.month') }}">الكشف الشهري</a>
  </div>
</div>

@if($players->isEmpty())
  <div class="card empty">لا يوجد لاعبين. <a href="{{ route('admin.players.create') }}" style="color:var(--green)">أضف لاعب</a></div>
@else
<form method="post" action="{{ route('admin.attendance.store') }}" data-att-sheet>
  @csrf
  <input type="hidden" name="date" value="{{ $date->toDateString() }}">
  <div class="card">
    <div class="row between" style="margin-bottom:6px">
      <div class="row">
        <button type="button" class="btn sm" data-mark-all>✓ الكل حاضر</button>
        <span class="muted">اللاعبين اللي حددوا موعد في {{ config('ams.weekdays.' . $date->dayOfWeek) }} بيظهروا الأول ومعاهم الساعة</span>
      </div>
      <button class="btn pri">حفظ الكشف</button>
    </div>

    @foreach($players as $p)
      @php $r = $records->get($p->id); $av = $avail->get($p->id); @endphp
      <div class="att-row" data-start="{{ $av ? $av->start_short : '' }}">
        <div class="row" style="flex-wrap:nowrap">
          @include('partials.avatar', ['p' => $p, 'size' => 'sm'])
          <div class="grow">
            <a class="nm" href="{{ route('admin.players.show', $p) }}">{{ $p->name }}</a>
            <div class="muted">{{ $p->sport_label }}
              @if($av)<span class="avail-chip">· موعده {{ $av->start_short }}{{ $av->end_short ? '-' . $av->end_short : '' }}</span>@endif
              @if($p->status === 'injured')<span class="badge down">مصاب</span>@endif</div>
          </div>
        </div>
        <div class="st">
          @foreach($cfg as $k => $s)
            <label><input type="radio" name="rows[{{ $p->id }}][status]" value="{{ $k }}" @checked($r && $r->status === $k)><span style="--c:{{ $s['color'] }}">{{ $s['label'] }}</span></label>
          @endforeach
          <label class="clr" title="مسح"><input type="radio" name="rows[{{ $p->id }}][status]" value="" @checked(!$r)><span>✕</span></label>
        </div>
        <div class="times">
          <input type="time" name="rows[{{ $p->id }}][check_in]" value="{{ $r && $r->check_in ? substr($r->check_in, 0, 5) : '' }}" data-in title="دخول">
          <input type="time" name="rows[{{ $p->id }}][check_out]" value="{{ $r && $r->check_out ? substr($r->check_out, 0, 5) : '' }}" data-out title="خروج">
        </div>
      </div>
    @endforeach

    <div class="row between mt"><span class="muted">{{ $records->count() }} من {{ $players->count() }} تم تسجيلهم</span><button class="btn pri">حفظ الكشف</button></div>
  </div>
</form>
@endif
@endsection
