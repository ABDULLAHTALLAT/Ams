@extends('layouts.app')
{{-- جدول الأسبوع من مواعيد اللاعبين | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'مواعيد اللاعبين')
@section('content')
<div class="top"><div><h1>مواعيد اللاعبين</h1><div class="sub">الأيام والساعات اللي حددها كل لاعب لحضوره</div></div></div>
<div class="weekgrid">
  @foreach(config('ams.week_order') as $wd)
    @php $list = $byDay->get($wd, collect()); @endphp
    <div class="wday" style="{{ now()->dayOfWeek === $wd ? 'border-color:var(--green)' : '' }}">
      <h3>{{ config('ams.weekdays.' . $wd) }} <span class="muted">({{ $list->count() }})</span></h3>
      @forelse($list as $a)
        <a class="slot" href="{{ route('admin.players.show', $a->player) }}" style="display:block">
          <b>{{ $a->player->name }}</b>
          <span class="num muted">{{ $a->start_short }}{{ $a->end_short ? ' - ' . $a->end_short : '' }}</span>
          @if($a->note)<div class="muted">{{ $a->note }}</div>@endif
        </a>
      @empty
        <div class="muted" style="margin-top:8px">—</div>
      @endforelse
    </div>
  @endforeach
</div>
@endsection
