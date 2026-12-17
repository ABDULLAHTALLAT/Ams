@extends('layouts.app')
{{-- إضافة / تعديل لاعب | @author Abdullah Tallat <tallata363@gmail.com> --}}
@php $isEdit = $player->exists; @endphp
@section('title', $isEdit ? 'تعديل لاعب' : 'لاعب جديد')
@section('content')
@php
  $v = fn ($k, $d = null) => old($k, $player->{$k} ?? $d);
  $dateVal = fn ($k) => old($k, $player->{$k} ? $player->{$k}->format('Y-m-d') : '');
@endphp
<div class="top">
  <h1>{{ $isEdit ? 'تعديل: ' . $player->name : 'إضافة لاعب جديد' }}</h1>
  <a class="btn" href="{{ $isEdit ? route('admin.players.show', $player) : route('admin.players.index') }}">رجوع</a>
</div>

<form method="post" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.players.update', $player) : route('admin.players.store') }}">
  @csrf
  @if($isEdit) @method('PUT') @endif

  <div class="card">
    <h2>البيانات الأساسية</h2>
    <div class="fields">
      <div><label>الاسم بالعربي *</label><input name="name" value="{{ $v('name') }}" required></div>
      <div><label>الاسم بالإنجليزي</label><input name="name_en" value="{{ $v('name_en') }}" dir="ltr" style="text-align:start"></div>
      <div><label>الرياضة *</label>
        <select name="sport">@foreach(config('ams.sports') as $k => $s)<option value="{{ $k }}" @selected($v('sport') === $k)>{{ $s['label'] }}</option>@endforeach</select></div>
      <div><label>المركز / التخصص</label><input name="position" value="{{ $v('position') }}" placeholder="مثال: جناح أيمن"></div>
      <div><label>المستوى *</label>
        <select name="level">@foreach(config('ams.levels') as $k => $l)<option value="{{ $k }}" @selected($v('level') === $k)>{{ $l }}</option>@endforeach</select></div>
      <div><label>النوع *</label>
        <select name="gender"><option value="male" @selected($v('gender') === 'male')>ذكر</option><option value="female" @selected($v('gender') === 'female')>أنثى</option></select></div>
      <div><label>تاريخ الميلاد</label><input type="date" name="birth_date" value="{{ $dateVal('birth_date') }}" max="{{ now()->subDay()->toDateString() }}"></div>
      <div><label>نوع التدريب *</label>
        <select name="training_type">@foreach(config('ams.training_types') as $k => $l)<option value="{{ $k }}" @selected($v('training_type') === $k)>{{ $l }}</option>@endforeach</select></div>
      <div><label>رقم القميص</label><input type="number" name="jersey_number" value="{{ $v('jersey_number') }}" min="0" max="999"></div>
      <div><label>القدم / اليد المسيطرة</label>
        <select name="dominant_side"><option value="">—</option>
          @foreach(['right' => 'يمين', 'left' => 'يسار', 'both' => 'الاثنين'] as $k => $l)<option value="{{ $k }}" @selected($v('dominant_side') === $k)>{{ $l }}</option>@endforeach</select></div>
      <div><label>الهاتف</label><input type="tel" name="phone" value="{{ $v('phone') }}" dir="ltr" style="text-align:start"></div>
      <div><label>هاتف ولي الأمر</label><input type="tel" name="parent_phone" value="{{ $v('parent_phone') }}" dir="ltr" style="text-align:start"></div>
      <div><label>الحالة *</label>
        <select name="status">@foreach(config('ams.player_status') as $k => $s)<option value="{{ $k }}" @selected($v('status') === $k)>{{ $s[0] }}</option>@endforeach</select></div>
      <div><label>صورة اللاعب</label><input type="file" name="photo" accept="image/*"></div>
    </div>
  </div>

  <div class="card mt">
    <h2>الباقة والاشتراك</h2>
    <div class="fields f3">
      <div><label>عدد حصص الباقة</label><input type="number" name="package_total" min="0" max="500" value="{{ $v('package_total', 0) }}"></div>
      <div><label>بداية احتساب الباقة</label><input type="date" name="package_start" value="{{ $dateVal('package_start') }}">
        <div class="hint">الحصص المستخدمة = أيام الحضور من هذا التاريخ</div></div>
      <div><label>تاريخ الانضمام</label><input type="date" name="joined_at" value="{{ $dateVal('joined_at') }}"></div>
    </div>
  </div>

  <div class="card mt">
    <h2>ملاحظات</h2>
    <div class="fields">
      <div><label>ملاحظات طبية وإصابات</label><textarea name="medical_notes">{{ $v('medical_notes') }}</textarea></div>
      <div><label>أهداف اللاعب</label><textarea name="goals">{{ $v('goals') }}</textarea></div>
    </div>
  </div>

  <div class="card mt">
    <h2>حساب دخول اللاعب (اختياري)</h2>
    <p class="muted" style="margin-bottom:10px">لو كتبت إيميل وكلمة سر، اللاعب هيقدر يدخل ويشوف داشبورده ويحدد مواعيده.</p>
    <div class="fields">
      <div><label>البريد الإلكتروني</label><input type="email" name="email" value="{{ old('email', $player->user?->email) }}" dir="ltr" style="text-align:start" autocomplete="off"></div>
      <div><label>كلمة السر {{ $player->user ? '(اتركها فاضية لو مش هتغيرها)' : '' }}</label><input type="text" name="password" autocomplete="new-password" dir="ltr" style="text-align:start" placeholder="6 حروف على الأقل"></div>
      @if($player->user)
        <label class="toggle wide"><input type="hidden" name="account_active" value="0"><input type="checkbox" name="account_active" value="1" @checked($player->user->is_active)> الحساب مفعّل (يقدر يدخل)</label>
      @endif
    </div>
  </div>

  <div class="row mt">
    <button class="btn pri">{{ $isEdit ? 'حفظ التعديلات' : 'إضافة اللاعب' }}</button>
    <a class="btn" href="{{ $isEdit ? route('admin.players.show', $player) : route('admin.players.index') }}">إلغاء</a>
  </div>
</form>

@if($isEdit)
  <form method="post" action="{{ route('admin.players.destroy', $player) }}" data-confirm="هتحذف اللاعب وكل سجلاته نهائياً. متأكد؟" style="margin-top:22px">
    @csrf @method('DELETE')
    <button class="btn danger">حذف اللاعب نهائياً</button>
  </form>
@endif
@endsection
