{{-- رسائل النجاح والأخطاء --}}
@if(session('ok'))
  <div class="flash ok" role="status">✓ {{ session('ok') }}</div>
@endif
@if($errors->any())
  <div class="flash bad" role="alert">
    <b>راجع البيانات:</b>
    <ul style="margin:4px 0 0;padding-inline-start:18px">
      @foreach(array_slice($errors->all(), 0, 6) as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
@endif
