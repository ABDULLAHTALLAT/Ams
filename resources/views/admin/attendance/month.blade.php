@extends('layouts.app')
{{-- الكشف الشهري للحضور (لاعبين × أيام) | @author Abdullah Tallat <tallata363@gmail.com> --}}
@section('title', 'الكشف الشهري')
@section('content')
@php $cfg = config('ams.attendance'); @endphp
<div class="top">
  <div><h1>الكشف الشهري</h1><div class="sub">{{ $start->translatedFormat('F Y') }}</div></div>
  <div class="row">
    <a class="btn" href="{{ route('admin.attendance.month', ['month' => $prev]) }}">→ السابق</a>
    <a class="btn" href="{{ route('admin.attendance.month', ['month' => $next]) }}">التالي ←</a>
    <a class="btn" href="{{ route('admin.attendance.index') }}">كشف اليوم</a>
  </div>
</div>
<div class="card">
  <div class="legend" style="justify-content:flex-start;margin:0 0 12px">
    @foreach($cfg as $k => $s)<span><i class="cell" style="--c:{{ $s['color'] }}">{{ $k }}</i> {{ $s['label'] }}</span>@endforeach
  </div>
  <div class="scroll">
    <table class="matrix">
      <thead><tr><th class="pl">اللاعب</th>@for($d = 1; $d <= $days; $d++)<th>{{ $d }}</th>@endfor<th>النسبة</th></tr></thead>
      <tbody>
      @foreach($players as $p)
        @php $pr = $rows->get($p->id, collect()); $c = $pr->whereIn('status', ['P', 'L'])->count(); $t = $c + $pr->where('status', 'A')->count(); @endphp
        <tr>
          <td class="pl"><a href="{{ route('admin.players.show', [$p, 'tab' => 'attendance']) }}" class="nm">{{ $p->name }}</a></td>
          @for($d = 1; $d <= $days; $d++)
            @php $r = $pr->get($d); @endphp
            <td>@if($r)<span class="cell" style="--c:{{ $cfg[$r->status]['color'] }}" title="{{ $cfg[$r->status]['label'] }}">{{ $r->status }}</span>@else<span class="cell none">·</span>@endif</td>
          @endfor
          <td class="num"><b>{{ $t ? round($c / $t * 100) . '%' : '—' }}</b></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
