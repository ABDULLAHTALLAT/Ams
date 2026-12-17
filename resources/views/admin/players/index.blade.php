@extends('layouts.app')
{{-- قائمة اللاعبين | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'اللاعبين')
@section('content')
<div class="top">
  <div><h1>اللاعبين</h1><div class="sub">{{ $players->count() }} لاعب</div></div>
  <a class="btn pri" href="{{ route('admin.players.create') }}">@include('partials.icon', ['n' => 'plus']) إضافة لاعب</a>
</div>

<form class="filters" method="get">
  <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم أو الكود">
  <select name="sport" onchange="this.form.submit()">
    <option value="">كل الرياضات</option>
    @foreach(config('ams.sports') as $k => $s)<option value="{{ $k }}" @selected(request('sport') === $k)>{{ $s['label'] }}</option>@endforeach
  </select>
  <select name="status" onchange="this.form.submit()">
    <option value="">كل الحالات</option>
    @foreach(config('ams.player_status') as $k => $s)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $s[0] }}</option>@endforeach
  </select>
  <button class="btn">بحث</button>
</form>

<div class="grid g3">
  @forelse($players as $p)
    <a class="card" href="{{ route('admin.players.show', $p) }}" style="display:block;border-top:3px solid {{ $p->sport_color }}">
      <div class="row" style="flex-wrap:nowrap">
        @include('partials.avatar', ['p' => $p])
        <div class="grow">
          <div class="nm">{{ $p->name }}</div>
          <div class="muted">{{ $p->code }} · {{ $p->sport_label }}</div>
        </div>
        <span class="badge {{ $p->status_class }}">{{ $p->status_label }}</span>
      </div>
      <div class="row mt muted">
        <span class="badge">{{ $p->level_label }}</span>
        <span class="badge">{{ $p->training_label }}</span>
        @if($p->age)<span class="badge">{{ $p->age }} سنة</span>@endif
      </div>
      @if($p->package_total)
        <div class="mt"><div class="row between muted"><span>الباقة</span><span class="num">{{ $p->package_used }} / {{ $p->package_total }}</span></div>
          <div class="bar"><i style="width:{{ min(100, $p->package_used / max(1, $p->package_total) * 100) }}%;--c:{{ $p->package_left <= config('ams.alerts.low_package') ? 'var(--gold)' : 'var(--green)' }}"></i></div></div>
      @endif
    </a>
  @empty
    <div class="card empty wide" style="grid-column:1/-1">لا يوجد لاعبين. <a href="{{ route('admin.players.create') }}" style="color:var(--green)">أضف أول لاعب</a></div>
  @endforelse
</div>
@endsection
