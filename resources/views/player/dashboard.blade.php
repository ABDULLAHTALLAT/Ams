@extends('layouts.app')
{{-- داشبورد اللاعب (للقراءة) + الجاهزية اليومية | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'داشبوردي')
@section('content')
@php $cfg = config('ams.attendance'); @endphp

<div class="banner" style="--img:url('{{ config('ams.images.player') }}')">
  <div class="row" style="flex-wrap:nowrap">
    @include('partials.avatar', ['p' => $player, 'size' => 'lg'])
    <div>
      <h1>أهلاً {{ explode(' ', $player->name)[0] }} 👋</h1>
      <div class="sub">{{ $player->sport_label }} · {{ $player->level_label }} · {{ $player->code }}</div>
      <div class="row" style="margin-top:6px">
        <span class="badge {{ $player->status_class }}">{{ $player->status_label }}</span>
        @if($todayAtt)<span class="badge" style="color:{{ $cfg[$todayAtt->status]['color'] }}">النهاردة: {{ $cfg[$todayAtt->status]['label'] }}</span>@endif
      </div>
    </div>
  </div>
  <div class="row">
    <a class="btn pri" href="{{ route('player.availability') }}">@include('partials.icon', ['n' => 'clock']) حدد مواعيدي</a>
    <a class="btn" href="{{ route('player.report') }}">@include('partials.icon', ['n' => 'file']) تقريري</a>
  </div>
</div>

{{-- الجاهزية اليومية --}}
<div class="card" style="margin-bottom:14px">
  <div class="row between"><h2>💪 جاهزيتك النهاردة</h2>@if($todayLog)<span class="badge up">تم التسجيل · {{ $todayLog->readiness }}%</span>@endif</div>
  <form method="post" action="{{ route('player.wellness') }}">
    @csrf
    <div class="grid g4" style="margin-bottom:10px">
      @foreach(['sleep_quality' => 'جودة النوم (5 = ممتاز)', 'mood' => 'المزاج (5 = ممتاز)', 'soreness' => 'ألم العضلات (5 = شديد)', 'fatigue' => 'الإرهاق (5 = شديد)'] as $name => $label)
        <div><label>{{ $label }}</label>
          <div class="scale">@for($i = 1; $i <= 5; $i++)<label><input type="radio" name="{{ $name }}" value="{{ $i }}" @checked((int) old($name, $todayLog->{$name} ?? 0) === $i) required><span>{{ $i }}</span></label>@endfor</div></div>
      @endforeach
    </div>
    <div class="fields f3 keep2">
      <div><label>ساعات النوم</label><input type="number" step="0.5" min="0" max="16" name="sleep_hours" value="{{ old('sleep_hours', $todayLog->sleep_hours ?? '') }}"></div>
      <div><label>مجهود آخر تمرين RPE (1-10)</label><input type="number" min="1" max="10" name="rpe" value="{{ old('rpe', $todayLog->rpe ?? '') }}"></div>
      <div><label>ملاحظة للمدرب</label><input name="note" maxlength="200" value="{{ old('note', $todayLog->note ?? '') }}"></div>
    </div>
    <button class="btn pri mt">{{ $todayLog ? 'تحديث' : 'تسجيل' }} الجاهزية</button>
  </form>
</div>

@include('partials.overview')

<div class="card mt">
  <h2>🕘 آخر أيام الحضور</h2>
  <div class="row">
    @forelse($recentAtt as $a)
      <span class="badge" style="color:{{ $a->status_color }}">{{ $a->date->format('m/d') }} · {{ $a->status_label }}</span>
    @empty
      <span class="empty" style="padding:0">لا يوجد حضور مسجل</span>
    @endforelse
  </div>
</div>

<details class="card mt">
  <summary style="cursor:pointer;font-weight:700">🔒 تغيير كلمة السر</summary>
  <form method="post" action="{{ route('player.password') }}" style="margin-top:12px">
    @csrf
    <div class="fields f3">
      <div><label>كلمة السر الحالية</label><input type="password" name="current_password" autocomplete="current-password" required></div>
      <div><label>كلمة السر الجديدة</label><input type="password" name="password" autocomplete="new-password" minlength="6" required></div>
      <div><label>تأكيد كلمة السر</label><input type="password" name="password_confirmation" autocomplete="new-password" required></div>
    </div>
    <button class="btn mt">تغيير</button>
  </form>
</details>
@endsection
