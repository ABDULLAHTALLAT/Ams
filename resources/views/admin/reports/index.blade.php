@extends('layouts.app')
{{-- التقارير والتصدير | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'التقارير')
@section('content')
<div class="top"><div><h1>التقارير والبيانات</h1><div class="sub">تقرير منفصل لكل لاعب + تصدير إكسيل</div></div></div>
<div class="grid g-main">
  <div class="card">
    <h2>تقرير اللاعب (طباعة / PDF)</h2>
    @forelse($players as $p)
      <div class="item">
        @include('partials.avatar', ['p' => $p, 'size' => 'sm'])
        <span class="grow"><span class="nm">{{ $p->name }}</span><div class="muted">{{ $p->sport_label }} · {{ $p->level_label }}</div></span>
        <a class="btn sm pri" href="{{ route('admin.players.report', $p) }}">فتح التقرير</a>
      </div>
    @empty
      <div class="empty">لا يوجد لاعبين</div>
    @endforelse
  </div>
  <div class="card">
    <h2>تصدير (CSV يفتح في Excel)</h2>
    <div class="row">
      @foreach(['players' => 'اللاعبين', 'attendance' => 'الحضور', 'measurements' => 'القياسات', 'tests' => 'الاختبارات', 'games' => 'المباريات'] as $k => $l)
        <a class="btn" href="{{ route('admin.export', $k) }}">⬇ {{ $l }}</a>
      @endforeach
    </div>
    <p class="muted mt">الملفات بترميز UTF-8 فالعربي بيظهر صح في إكسيل.</p>
  </div>
</div>
@endsection
