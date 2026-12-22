<!doctype html>
{{-- صفحة تسجيل الدخول | @author Abdullah Tallat <tallata363@gmail.com> --}}
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="theme-color" content="#0B0F19">
  <title>تسجيل الدخول | AMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script>try{var t=localStorage.getItem('ams-theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
</head>
<body>
<div class="auth">
  <section class="hero" aria-hidden="true" style="--img:url('{{ config('ams.images.login') }}')">
    <div class="brand" style="position:relative;z-index:1">
      <div class="logo">AMS</div>
      <div><b style="color:#fff">{{ config('ams.coach_name') }}</b><small style="color:#9fb0c8">{{ config('ams.coach_title') }}</small></div>
    </div>
    <div style="position:relative;z-index:1">
      <h2>إدارة اللاعبين<br>بأرقام حقيقية وتقارير احترافية</h2>
      <p>تابع حضور كل لاعب وقياساته وتطور لياقته وأرقامه في المباريات، وطلّع تقرير جاهز للطباعة بضغطة واحدة.</p>
      <div class="feat">
        <div><i>✓</i> حضور وغياب يومي بضغطة واحدة</div>
        <div><i>✓</i> داشبورد مستقلة لكل لاعب</div>
        <div><i>✓</i> مقارنة آخر قياسين وتطور الاختبارات</div>
        <div><i>✓</i> تقارير PDF مميزة للاعب وولي الأمر</div>
      </div>
    </div>
    <svg class="track" viewBox="0 0 800 300" fill="none" stroke="#10B981" stroke-width="2">
      <ellipse cx="400" cy="230" rx="380" ry="120"/><ellipse cx="400" cy="230" rx="330" ry="98" opacity=".7"/>
      <ellipse cx="400" cy="230" rx="280" ry="76" opacity=".5"/><ellipse cx="400" cy="230" rx="230" ry="54" opacity=".35"/>
    </svg>
  </section>

  <section class="panel">
    <div class="login">
      <div class="brand" style="margin-bottom:22px">
        <div class="logo">AMS</div>
        <div><b>{{ config('ams.coach_name') }}</b><small>نظام إدارة اللاعبين</small></div>
      </div>
      <h1>أهلاً بيك 👋</h1>
      <p class="muted" style="margin-bottom:16px">سجّل دخولك علشان تكمل</p>

      <form method="post" action="{{ route('login.submit') }}" class="card" novalidate>
        @csrf
        @if($errors->any())<div class="flash bad">{{ $errors->first() }}</div>@endif

        <div class="field">
          <label for="email">البريد الإلكتروني</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" inputmode="email" placeholder="name@example.com" required autofocus dir="ltr" style="text-align:start">
        </div>
        <div class="field">
          <label for="password">كلمة السر</label>
          <div class="pw">
            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="••••••••" required dir="ltr" style="text-align:start;padding-inline-end:64px">
            <button type="button" data-toggle-pw="#password">إظهار</button>
          </div>
        </div>
        <label class="toggle" style="margin-bottom:16px"><input type="checkbox" name="remember" value="1"> تذكرني على هذا الجهاز</label>
        <button class="btn pri block" style="padding:12px;font-size:15px">دخول</button>
      </form>

      @if(app()->environment('local'))
        <div class="demo">
          <b>حسابات تجريبية</b> (كلمة السر <code>password</code>) - اضغط للتعبئة:
          <button type="button" data-fill="{{ env('AMS_ADMIN_EMAIL', 'admin@ams.test') }}" data-pass="{{ env('AMS_ADMIN_PASSWORD', 'password') }}">👨‍🏫 المدرب: <code>{{ env('AMS_ADMIN_EMAIL', 'admin@ams.test') }}</code></button>
          <button type="button" data-fill="player1@ams.test">🏃 لاعب: <code>player1@ams.test</code></button>
        </div>
      @endif
      <p class="muted" style="text-align:center;margin-top:18px">AMS © {{ date('Y') }} · تطوير Abdullah Tallat</p>
    </div>
  </section>
</div>
<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
