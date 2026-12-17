{{-- صورة اللاعب أو أول حرفين من اسمه. المتغيرات: $p (Player) و $size (sm|lg اختياري) --}}
@if($p->photo_url)
  <img class="av {{ $size ?? '' }}" style="--c:{{ $p->sport_color }}" src="{{ $p->photo_url }}" alt="{{ $p->name }}" loading="lazy">
@else
  <span class="av {{ $size ?? '' }}" style="--c:{{ $p->sport_color }}">{{ $p->initials }}</span>
@endif
