{{-- The gold and burgundy clock of the booking page. js/book.js turns its hands to the chosen time. --}}
<div class="bk-clock {{ $class ?? '' }}" data-clock aria-hidden="true">
    <span class="rim"></span><span class="ck-face">@for ($i = 0; $i < 12; $i++)<i style="--a:{{ $i * 30 }}deg"></i>@endfor<b class="h"></b><b class="m"></b><b class="s"></b><u></u></span><span class="glass"></span>
</div>
