<!doctype html>
{{-- القالب الرئيسي للأدمن واللاعب | @author Abdullah Tallat <tallata363@gmail.com> --}}
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="theme-color" content="#0B0F19">
  <title>@yield('title', 'لوحة التحكم') | AMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script>try{var t=localStorage.getItem('ams-theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
  @stack('head')
</head>
<body>
@php
  $u = auth()->user();
  $links = $u->isAdmin()
    ? [
        ['admin.dashboard', 'الرئيسية', 'home', 'admin.dashboard'],
        ['admin.players.index', 'اللاعبين', 'users', 'admin.players.*'],
        ['admin.attendance.index', 'الحضور', 'check', 'admin.attendance.*'],
        ['admin.schedule', 'المواعيد', 'clock', 'admin.schedule'],
        ['admin.reports.index', 'التقارير', 'file', 'admin.reports.*'],
      ]
    : [
        ['player.dashboard', 'داشبوردي', 'home', 'player.dashboard'],
        ['player.availability', 'مواعيدي', 'clock', 'player.availability'],
        ['player.report', 'تقريري', 'file', 'player.report'],
      ];
@endphp
<div class="shell">
  <aside class="side">
    <div class="brand">
      <div class="logo">AMS</div>
      <div><b>{{ config('ams.coach_name') }}</b><small>{{ $u->isAdmin() ? 'لوحة المدرب' : 'لوحة اللاعب' }}</small></div>
    </div>
    <nav class="nav">
      @foreach($links as [$route, $label, $icon, $match])
        <a href="{{ route($route) }}" class="{{ request()->routeIs($match) ? 'on' : '' }}">@include('partials.icon', ['n' => $icon]) {{ $label }}</a>
      @endforeach
    </nav>
    <div class="side-foot">
      <div class="me">
        <span class="av sm">{{ mb_substr($u->name, 0, 1) }}</span>
        <div class="grow"><div class="nm" style="font-size:13px">{{ $u->name }}</div><div class="muted">{{ $u->email }}</div></div>
      </div>
      <div class="row">
        <button type="button" class="icon-btn" data-theme-toggle title="تبديل الوضع">@include('partials.icon', ['n' => 'sun'])</button>
        <form method="post" action="{{ route('logout') }}" class="grow">@csrf
          <button class="btn block">@include('partials.icon', ['n' => 'out']) خروج</button>
        </form>
      </div>
    </div>
  </aside>

  <main class="main">
    @include('partials.flash')
    @yield('content')
  </main>
</div>

<nav class="bottom" aria-label="التنقل">
  @foreach($links as [$route, $label, $icon, $match])
    <a href="{{ route($route) }}" class="{{ request()->routeIs($match) ? 'on' : '' }}">@include('partials.icon', ['n' => $icon]) {{ $label }}</a>
  @endforeach
  <a href="#" data-theme-toggle>@include('partials.icon', ['n' => 'sun']) الوضع</a>
  <form method="post" action="{{ route('logout') }}" style="display:contents">@csrf
    <a href="#" onclick="this.closest('form').submit();return false">@include('partials.icon', ['n' => 'out']) خروج</a>
  </form>
</nav>
<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
