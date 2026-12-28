{{-- "What Clients Say": the active testimonials of the admin area as a 3D carousel.
     Without one, visitors see nothing and the owner sees a marked sample. --}}
@php
    $said = App\Models\Testimonial::front();
    $sample = $said->isEmpty();
    $said = $sample ? collect([App\Models\Testimonial::sample()]) : $said;
    // With few reviews the last card invites the next client.
    $invite = $said->count() < 3;
    $total = $said->count() + ($invite ? 1 : 0);
    $write = function (string $key) {
        $word = config("lettering.{$key}");

        return '<svg class="ts-w" viewBox="'.$word['box'].'" aria-hidden="true">'.collect($word['letters'])->map(fn ($d, $i) => "<path pathLength=\"100\" style=\"--s:{$i}\" d=\"{$d}\"/>")->implode('').'</svg>';
    };
    $go = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16m-6-6 6 6-6 6"/></svg>';
    $curl = '<svg class="ts-curl" viewBox="0 0 170 24" aria-hidden="true"><path d="M85 3l7 9-7 9-7-9zM76 12C62-2 38 2 30 12c10 9 34 10 46 0M94 12c14-14 38-10 46 0-10 9-34 10-46 0M52 12C36 6 18 6 2 12M118 12c16-6 34-6 50 0"/></svg>';
    $safe = '<svg viewBox="0 0 48 48" aria-hidden="true"><path class="a" d="M24 4c5 4 11 6 18 6v14c0 10-7 17-18 21C13 41 6 34 6 24V10c7 0 13-2 18-6z"/><path class="b" d="m16.500 24.500 5.500 5.500 10.500-11"/></svg>';
    $bag = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 3h6a2 2 0 0 1 2 2v1h3a2 2 0 0 1 2 2v4.200c-2.600 1.100-5.300 1.700-8 1.900V13a1 1 0 0 0-1-1h-2a1 1 0 0 0-1 1v1.100c-2.700-.2-5.400-.8-8-1.900V8a2 2 0 0 1 2-2h3V5a2 2 0 0 1 2-2zm0 3h6V5H9zM2 14.300c2.500 1 5.200 1.600 8 1.800V17a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-.9c2.800-.2 5.500-.8 8-1.800V19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z"/></svg>';
    $heart = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21C5 15.500 2 12.300 2 8.300A5.300 5.300 0 0 1 7.300 3C9.200 3 11 4 12 5.600 13 4 14.800 3 16.700 3A5.300 5.300 0 0 1 22 8.300c0 4-3 7.200-10 12.700z"/></svg>';
@endphp
@if (! $sample || auth()->check())
<section class="ts" id="testimonials" aria-labelledby="ts-t" data-live>
    <svg width="0" height="0" class="defs" aria-hidden="true"><defs>
        <linearGradient id="ts-ink" x1="0" y1="0" x2="1" y2=".7"><stop stop-color="#dd9742"/><stop offset=".5" stop-color="#b8661c"/><stop offset="1" stop-color="#d99a4a"/></linearGradient>
        <linearGradient id="ts-lite" x1="0" y1="0" x2="1" y2=".4"><stop stop-color="#ffdf9e"/><stop offset=".55" stop-color="#e8a94f"/><stop offset="1" stop-color="#d08a35"/></linearGradient>
        <linearGradient id="ts-leaf" x1=".1" y1="0" x2=".7" y2="1"><stop stop-color="#fffaf3"/><stop offset=".6" stop-color="#fcebd6"/><stop offset="1" stop-color="#eec998"/></linearGradient>
        <linearGradient id="ts-rim" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#f6d79c"/><stop offset=".45" stop-color="#d59a45"/><stop offset=".7" stop-color="#ffe9bd"/><stop offset="1" stop-color="#b87a2c"/></linearGradient>
        <linearGradient id="ts-gold" x1="0" y1="0" x2=".5" y2="1"><stop stop-color="#ffe6a8"/><stop offset=".45" stop-color="#dfa544"/><stop offset="1" stop-color="#a86a1c"/></linearGradient>
        <linearGradient id="ts-gold2" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#c9842a"/><stop offset="1" stop-color="#8e5313"/></linearGradient>
        <symbol id="ts-star" viewBox="0 0 48 48"><path fill="url(#ts-gold)" d="M24 2l6.500 14.300L46 18 34.500 28.700 37.700 44.500 24 36.500 10.300 44.500l3.200-15.800L2 18l15.500-1.700z"/><path fill="url(#ts-gold2)" opacity=".62" d="M24 2v23l6.500-8.700zM46 18 24 25l10.500 3.700zM37.700 44.500 24 25v11.500zM10.300 44.500 24 25l-10.500 3.700zM2 18l22 7-6.500-8.700z"/><path fill="#fff3cf" opacity=".55" d="M24 2v23l-6.500-8.700zM2 18l22 7-10.500 3.700z"/></symbol>
        <symbol id="ts-plain" viewBox="0 0 48 48"><path fill="#ecd9c2" d="M24 2l6.500 14.300L46 18 34.500 28.700 37.700 44.500 24 36.500 10.300 44.500l3.200-15.800L2 18l15.500-1.700z"/></symbol>
    </defs></svg>
    <div class="scene" aria-hidden="true">
        <div class="silk ts-s1" data-p=".06"><img src="{{ $art('silk-gold') }}" alt="" width="860" height="860" loading="lazy" decoding="async"></div>
        <div class="silk ts-s2" data-p="-.05"><img src="{{ $art('silk-gold') }}" alt="" width="860" height="860" loading="lazy" decoding="async"></div>
        <i class="ts-arc"></i>
    </div>
    <div class="wrap">
        <div class="ts-head" data-r="up">
            <p class="ts-pill"><svg viewBox="0 0 34 26" aria-hidden="true"><path d="M13 2C6 4 2 9 2 16c0 5 3 8 6.500 8S15 21 15 17.500 12.500 11 9 11c0-3 2-5.500 5-7zM31 2c-7 2-11 7-11 14 0 5 3 8 6.500 8S33 21 33 17.500 30.500 11 27 11c0-3 2-5.500 5-7z" fill="url(#ts-gold)"/></svg>Testimonial</p>
            <h2 id="ts-t">What Clients <span class="sr">Say</span>{!! $write('say') !!}</h2>
            <p class="ts-sub">Real words from real clients.</p>{!! $curl !!}
            @if ($sample)<p class="ts-note">Only you see this sample. <a href="{{ route('admin.testimonials.create') }}">Add your first real review</a> and the section goes live for everybody.</p>@endif
        </div>

        <div class="ts-grid" id="say" role="region" aria-roledescription="carousel" aria-label="Client reviews" tabindex="0">
            <div class="ts-left" data-r="left3">
                @foreach ($said as $t)
                    <aside @class(['ts-side', 'on' => $loop->first]) aria-label="About this review">
                        <span class="ts-seal">{!! $safe !!}</span>
                        <h3>{{ $sample ? 'Sample Review' : 'Real Review' }}</h3>
                        <dl>
                            <div><i><x-soc :n="$t->from[1]"/></i><dt>Source</dt><dd>{{ $t->from[0] }}</dd></div>
                            @if ($t->project)<div><i>{!! $bag !!}</i><dt>Project</dt><dd>{{ $t->project }}</dd></div>@endif
                            <div class="g"><i>{!! $heart !!}</i><dt>Shared</dt><dd>{{ $t->from[2] }}</dd></div>
                        </dl>
                        <p>{!! $safe !!}{{ $sample ? 'This is how it will look.' : 'Authentic feedback from a real client.' }}</p>
                    </aside>
                @endforeach
                @if ($invite)
                    <aside class="ts-side" aria-label="How it works">
                        <span class="ts-seal">{!! $safe !!}</span>
                        <h3>Your Review</h3>
                        <dl>
                            <div><i><x-soc n="chat"/></i><dt>Send it</dt><dd>With a Message</dd></div>
                            <div><i>{!! $bag !!}</i><dt>About</dt><dd>Your Project</dd></div>
                            <div class="g"><i>{!! $heart !!}</i><dt>Shown</dt><dd>With Your OK</dd></div>
                        </dl>
                        <p>{!! $safe !!}Only real words, never edited.</p>
                    </aside>
                @endif
            </div>

            <div class="ts-mid" data-r="rise">
                @foreach ($said as $t)
                    <article @class(['ts-card', 'on' => $loop->first]) role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $total }}">
                        <p class="ts-stars" role="img" aria-label="{{ $t->rating }} out of 5 stars">@for ($i = 1; $i <= 5; $i++)<svg style="--k:{{ $i }}" aria-hidden="true"><use href="#{{ $i <= $t->rating ? 'ts-star' : 'ts-plain' }}"/></svg>@endfor</p>
                        <blockquote class="q{{ $t->size }}"><p>{!! nl2br(e($t->quote)) !!}</p></blockquote>
                        <span class="ts-line" aria-hidden="true"></span>
                        <div class="ts-who">
                            <span class="ts-ring">@if ($t->avatar_url)<img src="{{ $t->avatar_url }}" alt="{{ $t->name }}" {!! App\Support\Pic::size($t->avatar_url) !!} loading="lazy" decoding="async">@else<b aria-hidden="true">{{ mb_substr($t->initials, 0, 1) }}<s>{{ mb_substr($t->initials, 1) }}</s></b>@endif</span>
                            <p class="ts-name"><b>{{ $t->name }}</b>@if ($t->by)<span>{{ $t->by }}</span>@endif</p>
                            <p @class(['ts-ok', 'f-'.$t->from[1]])><x-soc :n="$t->from[1]"/><span><b>{{ $t->link ? 'Verified' : 'Shared' }}</b>{{ $t->link ? $t->from[0].' Review' : $t->from[2] }}@if ($t->link)<svg class="tk" viewBox="0 0 24 24" aria-hidden="true"><path d="m4 13 5.500 6L21 5"/></svg>@endif</span></p>
                        </div>
                        @if ($t->link)<a class="ts-go" href="{{ $sample ? '#testimonials' : $t->link }}" @unless ($sample) target="_blank" rel="noopener nofollow" @endunless data-magnet><x-soc :n="$t->from[1]"/>Read on {{ $t->from[0] }}<i>{!! $go !!}</i></a>@endif
                    </article>
                @endforeach
                @if ($invite)
                    <article class="ts-card" role="group" aria-roledescription="slide" aria-label="{{ $total }} of {{ $total }}">
                        <p class="ts-stars" aria-hidden="true">@for ($i = 1; $i <= 5; $i++)<svg style="--k:{{ $i }}"><use href="#ts-plain"/></svg>@endfor</p>
                        <p class="ts-ask">Worked with me? <br>Your words could be here.</p>
                        <span class="ts-line" aria-hidden="true"></span>
                        <div class="ts-who"><span class="ts-ring"><b aria-hidden="true"><s>+</s></b></span><p class="ts-name"><b>Your Name</b><span>Two or three honest sentences are enough</span></p></div>
                        <a class="ts-go" href="{{ route('contact') }}" data-magnet><x-soc n="chat"/>Send Your Review<i>{!! $go !!}</i></a>
                    </article>
                @endif
                <svg class="ts-leaf" viewBox="0 0 202 212" aria-hidden="true"><path d="M8 210C2 178 4 138 4 104 4 40 44 6 112 4c30-1 60 4 84-2 8 0 6 10-2 14-14 32-12 60-22 96-12 44-52 62-98 66-28 2-50 8-66 32z" fill="url(#ts-leaf)" stroke="url(#ts-rim)" stroke-width="4.500" stroke-linejoin="round"/><path d="M8 208c2-22 10-30 26-36l2 34c-10-4-20-4-28 2z" fill="#d9a55c" opacity=".55"/><g fill="url(#ts-gold)" stroke="#fff2d2" stroke-width="1.200"><path d="M82 34C56 42 44 62 44 84c0 16 9 27 23 27 12 0 21-8 21-20s-9-20-20-20c-3 0-6 .6-8 1.600C62 58 70 46 84 38zM136 44c10 6 14 16 12 26-3-3-7-4-11-4-12 0-20 8-20 19 0 10 8 17 18 17 3 0 5-.4 7-1-4 14-14 26-28 34l3 4c24-10 42-34 42-62 0-20-8-34-20-38z"/></g></svg>
            </div>

            <div class="ts-nav">
                <button type="button" class="ts-prev" aria-label="Previous review" aria-controls="say"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
                <div class="ts-dots">@for ($i = 0; $i < $total; $i++)<button type="button" data-say="{{ $i }}" @class(['on' => ! $i]) aria-label="Show review {{ $i + 1 }}"><i></i></button>@endfor</div>
                <button type="button" class="ts-next" aria-label="Next review" aria-controls="say"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>

            <div class="ts-more" data-r="right3">
                <span class="ts-seal" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 4v16M4 12h16"/></svg></span>
                @if ($said->count() > 1)
                    <h3>More Reviews</h3>
                    <ul>
                        @foreach ($said->take(4) as $i => $t)<li><button type="button" data-say="{{ $i }}" @if ($i === 0) aria-current="true" @endif><b aria-hidden="true">{{ $t->initials }}</b><span><strong>{{ $t->name }}</strong><small>{{ Str::limit($t->quote, 34) }}</small></span></button></li>@endforeach
                    </ul>
                @else
                    <h3>More reviews will appear here automatically</h3>
                    <p>New words from clients show up in this place.</p>
                    <ul class="ts-ghost" aria-hidden="true">@for ($i = 0; $i < 3; $i++)<li><i></i><span></span></li>@endfor</ul>
                @endif
                {!! $curl !!}
            </div>
        </div>

        <div class="ts-band" data-r="rise">
            <span class="ts-hands" aria-hidden="true"><svg viewBox="0 0 64 64"><path fill="url(#ts-gold)" d="M32 6c.8 4.800 2.200 6.200 7 7-4.800.8-6.200 2.200-7 7-.8-4.800-2.200-6.200-7-7 4.800-.8 6.200-2.200 7-7zM4 27l9-5 5 12-7 9zM60 27l-9-5-5 12 7 9zM20 24l10-1.500 3 1-9 6.500c-1.500 1.200-1.300 3 .2 4 1.700 1 3.800.8 5.800-.4l5-3 13 10.500c1.200 1 1.300 2.500.4 3.500s-2.500 1-3.600.2l-1.300-1c.9 1.200.8 2.600-.2 3.500-1.100.9-2.600.8-3.800-.2l-1-.8c.6 1.200.3 2.500-.8 3.200-1.200.8-2.600.5-3.700-.4l-1-.8c.2 1-.2 1.900-1 2.400-1.200.7-2.500.3-3.500-.6l-2-1.700c.900-1.500.7-3.200-.6-4.200-.9-.7-2-.9-3-.5-.1-1.300-.8-2.300-2-2.800-1-.4-2-.3-2.900.200-.4-1.100-1.200-1.900-2.400-2.100l-1.300-.1-2-2.700 4.500-10.500zM44 24l-5-1.500c-1.500-.4-3-.2-4.300.600l-8 5.400c-.6.500-.5 1 0 1.300.8.400 1.700.200 2.500-.300l6-3.600L50 37l-4-11.500z"/></svg></span>
            <div><p class="ts-next-t">Your project <span class="sr">could be next</span>{!! $write('benext') !!}</p><p>Let’s build something great together.</p></div>
            <a class="ts-start" href="{{ route('contact') }}" data-magnet>Start a Project<i>{!! $go !!}</i></a>
        </div>
    </div>
</section>
@js('js/say.js')
@endif
