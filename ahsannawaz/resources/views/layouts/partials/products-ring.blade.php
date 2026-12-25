{{-- "Real Products I Have Built": every active project of the admin area moves on a circle (js/ring.js).
     The one in the middle and the card on the right show the chosen project. --}}
@php
    $all = App\Models\Project::showcase()->sortBy(fn ($project) => $project->is_featured ? 0 : 1)->values();
    $rounds = $all->count() > 0 && $all->count() < 5 ? 2 : 1; // a few projects fill the circle twice
@endphp
@if ($all->isNotEmpty())
<section class="rp" id="products" data-live data-ring>
    <div class="rp-back" aria-hidden="true">
        <i class="rp-silk"><img src="{{ asset('images/home/silk-cream.webp') }}" alt="" width="1100" height="460" loading="lazy" decoding="async"></i><i class="rp-silk two"><img src="{{ asset('images/home/silk-cream.webp') }}" alt="" width="1100" height="460" loading="lazy" decoding="async"></i>
        <svg class="rp-curl a" viewBox="0 0 320 300" fill="none"><path pathLength="100" d="M4 226C70 250 180 150 190 60 196 12 160 0 140 40 104 116 84 210 30 240-2 256-4 200 40 172 110 130 210 170 262 96"/><path pathLength="100" d="M60 300C150 250 220 150 320 40"/></svg>
        <svg class="rp-curl b" viewBox="0 0 320 300" fill="none"><path pathLength="100" d="M0 60C10 10 110 0 124 60 134 106 70 120 56 84M0 130C70 230 190 200 260 180 330 160 320 250 240 236 150 220 90 170 20 200"/></svg>
        <svg class="rp-curl c" viewBox="0 0 320 300" fill="none"><path pathLength="100" d="M20 0C160 20 270 120 316 290"/><path pathLength="100" d="M80 0C200 30 290 130 320 230"/></svg>
    </div>
    <div class="rp-in">
        <div class="rp-head">
            <p class="rp-eye" data-r="up"><span>Real Products</span></p>
            <h2 data-r="up" style="--i:1">Real Products <em>I Have Built</em></h2>{!! $swoosh !!}
            <p class="rp-sub" data-r="up" style="--i:2">{{ $all->count() }} real {{ Str::plural('project', $all->count()) }}, built for real businesses — <br><i>rotate the circle</i> to explore.</p>
        </div>

        <div class="rp-stage">
            <span class="rp-ring" aria-hidden="true"></span><span class="rp-ring in" aria-hidden="true"></span><span class="rp-ring dash" aria-hidden="true"></span><i class="rp-comet" aria-hidden="true"></i><i class="rp-comet" aria-hidden="true"></i>
            <svg class="rp-arrow a" viewBox="0 0 280 280" fill="none" aria-hidden="true"><path id="rp-way" d="M4 276C24 150 120 40 262 14"/><path class="tip" d="m258 4 16 8-12 14Z"/><text dy="-14"><textPath href="#rp-way" startOffset="36%">ROTATE</textPath></text></svg>
            <svg class="rp-arrow b" viewBox="0 0 240 230" fill="none" aria-hidden="true"><path d="M2 224C110 200 200 120 226 14"/><path class="tip" d="m212 20 18-18 6 24Z"/></svg>

            @for ($round = 0; $round < $rounds; $round++)
                @foreach ($all as $i => $project)
                    <a href="{{ $project->url }}" class="rp-card" data-i="{{ $i }}" aria-label="{{ $project->title }}, {{ $project->line }}" draggable="false" @if ($round) aria-hidden="true" tabindex="-1" @endif><span class="rp-box"><span class="rp-shot">@include('layouts.partials.project-screen')</span><span class="rp-n">@include('layouts.partials.project-logo')<span><b>{{ $project->title }}</b><small>{{ $project->type['name'] }}</small></span></span></span></a>
                    <i class="rp-bead" aria-hidden="true"></i>
                @endforeach
            @endfor

            @php $project = $all->first(); @endphp
            <div class="rp-mid" data-tilt>
                <span class="rp-tag">Featured Project<i></i></span>
                <div class="rp-view" aria-hidden="true"><div class="rp-layer on">@include('layouts.partials.project-screen')</div></div>
                <div class="rp-foot"><span class="rp-logo">@include('layouts.partials.project-logo')</span><span class="rp-t"><b>{{ $project->title }}</b><small>{{ $project->line }}</small></span><a href="{{ $project->url }}" class="btn btn-burg rp-go">View Case Study <x-hi n="arrow"/></a></div>
            </div>
        </div>

        <div class="rp-side" data-r="up" aria-live="off">
            <svg class="rp-orn" viewBox="0 0 160 140" fill="none" aria-hidden="true"><path d="M20 6C70 4 100 14 116 30 104 14 124 4 130 20 134 34 118 38 112 30M154 120C156 70 146 44 130 28M70 6C84 10 96 20 100 34 110 44 122 48 130 60 140 76 146 96 148 120"/></svg>
            <span class="rp-tag">Selected Project</span>
            <div class="rp-infos">
                @foreach ($all as $i => $project)
                    @php
                        $problem = $project->tell('problem_text'); $solution = $project->tell('solution_text');
                        $facts = collect(['Type' => $project->type['name'], 'Role' => $project->role, 'Platform' => $project->platform])->filter();
                    @endphp
                    <article @class(['rp-info', 'on' => ! $i]) data-i="{{ $i }}" data-url="{{ $project->url }}">
                        <div class="rp-name" style="--k:0"><span class="rp-logo">@include('layouts.partials.project-logo')</span><div><h3 @class(['long' => mb_strlen($project->title) > 13])>{{ $project->title }}</h3><p>{{ $project->line }}</p></div></div>
                        <div class="rp-say" style="--k:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="22" cy="26" r="18"/><circle cx="22" cy="26" r="11"/><circle cx="22" cy="26" r="4"/><path d="M22 26 40 8m-6-1v7h7l5-5h-6V3Z"/></svg><div><h4>{{ $problem ? 'Problem' : 'The Project' }}</h4><p>{{ $problem ?: $project->description }}</p></div></div>
                        @if ($solution || $project->features)
                            <div class="rp-say" style="--k:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M42 20a19 19 0 1 1-8-12"/><path d="m15 23 8 8L43 11"/></svg><div><h4>{{ $solution ? 'Solution' : 'What It Does' }}</h4><p>{{ $solution ?: collect($project->features)->take(5)->implode(', ') }}</p></div></div>
                        @endif
                        @if ($project->tech_stack)<div class="rp-tech" style="--k:3"><small>Tech Stack</small><ul>@foreach (array_slice($project->tech_stack, 0, 4) as $tech)<li>{{ $tech }}</li>@endforeach</ul></div>@endif
                        <dl class="rp-facts" style="--k:4">@foreach ($facts as $name => $fact)<div><dt>{{ $name }}</dt><dd>{{ $fact }}</dd></div>@endforeach</dl>
                        <a href="{{ $project->url }}" class="btn btn-burg rp-full" style="--k:5">View Full Case Study <x-hi n="arrow"/></a>
                    </article>
                @endforeach
            </div>
        </div>

        @if ($all->count() > 1)
            <div class="rp-nav"><button type="button" class="rp-prev" aria-label="Previous project"><x-hi n="left"/></button><span class="rp-dots" aria-hidden="true">@for ($i = 0; $i < min($all->count(), 8); $i++)<i @class(['on' => ! $i])></i>@endfor</span><button type="button" class="rp-next" aria-label="Next project"><x-hi n="right"/></button></div>
            <ul class="rp-pills">@foreach ($all as $i => $project)<li data-r="up" style="--i:{{ $i % 8 }}"><button type="button" data-pick="{{ $i }}" aria-pressed="{{ $i ? 'false' : 'true' }}">@include('layouts.partials.project-logo')<span><b>{{ $project->title }}</b><small>{{ $project->type['name'] }}</small></span></button></li>@endforeach</ul>
        @endif
    </div>
</section>
@endif
