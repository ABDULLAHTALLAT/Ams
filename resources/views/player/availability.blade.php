@extends('layouts.app')
{{-- اللاعب يحدد أيام حضوره وساعتها | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'مواعيدي')
@section('content')
<div class="top"><div><h1>مواعيد حضوري</h1><div class="sub">اختار الأيام اللي هتقدر تيجي فيها والساعة، والمدرب هيشوفها فوراً</div></div></div>
<form method="post" action="{{ route('player.availability.save') }}" class="card">
  @csrf
  <div class="days">
    @foreach(config('ams.week_order') as $wd)
      @php
        $s = $slots->get($wd);
        $on = old("days.$wd.on", $s ? 1 : 0);
        $start = old("days.$wd.start", $s ? $s->start_short : '17:00');
        $end = old("days.$wd.end", $s ? $s->end_short : '');
      @endphp
      <div class="day {{ $on ? 'on' : '' }}" data-day>
        <label class="toggle"><input type="checkbox" name="days[{{ $wd }}][on]" value="1" @checked($on) onchange="this.closest('[data-day]').classList.toggle('on',this.checked)"> <b>{{ config('ams.weekdays.' . $wd) }}</b></label>
        <div class="inner">
          <div><label>من الساعة</label><input type="time" name="days[{{ $wd }}][start]" value="{{ $start }}"></div>
          <div><label>إلى (اختياري)</label><input type="time" name="days[{{ $wd }}][end]" value="{{ $end }}"></div>
          <div><label>ملاحظة</label><input name="days[{{ $wd }}][note]" value="{{ old("days.$wd.note", $s->note ?? '') }}" maxlength="120" placeholder="مثال: بعد المدرسة"></div>
        </div>
      </div>
    @endforeach
  </div>
  <button class="btn pri mt" style="padding:11px 22px">حفظ مواعيدي</button>
</form>
@endsection
