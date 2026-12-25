@extends('admin.layout')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('crumb', 'Overview of your portfolio content')

@section('content')

@php
    /* Every figure on this page is plotted server-side and shipped as finished
       SVG. The script in the footer only animates it from a start state, so the
       numbers are on the page whether or not it runs. */
    $G = '\App\Support\Chart';

    // Categorical identity, assigned in a fixed order and never cycled. Both
    // modes' steps are validated in theme.css against that mode's surface.
    $cat = ['var(--cat-1)', 'var(--cat-2)', 'var(--cat-3)'];

    // Ordinal ramp, weakest to strongest — one hue, light to dark.
    $levelColor = ['good' => 'var(--ramp-1)', 'advanced' => 'var(--ramp-2)', 'expert' => 'var(--ramp-3)'];

    // ucfirst() alone would render these as "Cms" / "Api" / "Wordpress".
    $labelMap = [
        'cms' => 'CMS', 'api' => 'API', 'seo' => 'SEO', 'ui' => 'UI', 'ux' => 'UX',
        'wordpress' => 'WordPress', 'ios' => 'iOS',
    ];
    $label = fn ($v) => $labelMap[strtolower($v)] ?? ucfirst($v);

    /* ── KPI sparkline ──────────────────────────────────────────────────────
       A twelve-month cumulative run as a small filled wave. No axis, so it
       carries shape only — the figure above it carries the number, and the
       growth card's table view carries every value. */
    $sparkline = function (array $values) use ($G) {
        $w = 132; $h = 40; $padT = 7; $padB = 9;

        $lo = min($values);
        $hi = max($values);

        // Nothing has ever been added, so there is no shape to draw. A flat
        // line along the floor would read as a filled bar at this size — which
        // is the one thing this figure must not look like.
        if ($hi === 0) {
            return null;
        }

        $n = max(1, count($values) - 1);

        $pts = [];
        foreach ($values as $i => $v) {
            $pts[] = [
                ($i / $n) * $w,
                // A run that never changes is still worth showing: it rides
                // flat rather than being stretched by a zero span.
                $hi === $lo ? $padT : $padT + (1 - ($v - $lo) / ($hi - $lo)) * ($h - $padT - $padB),
            ];
        }

        return [
            'wave' => $G::wave($pts, $h),
            'line' => $G::smooth($pts),
        ];
    };

    $kpis = [
        ['key' => 'skills', 'label' => 'Skills', 'ico' => '⚡', 'value' => $stats['total_skills'],
         'sub' => $stats['active_skills'].' live on the site', 'color' => $cat[0]],
        ['key' => 'projects', 'label' => 'Projects', 'ico' => '◧', 'value' => $stats['total_projects'],
         'sub' => $stats['featured'].' featured · '.$stats['active_projects'].' live', 'color' => $cat[1]],
        ['key' => 'posts', 'label' => 'Blog posts', 'ico' => '✎', 'value' => $stats['total_posts'],
         'sub' => $stats['published_posts'].' published', 'color' => $cat[2]],
        ['key' => 'messages', 'label' => 'Messages', 'ico' => '✉', 'value' => $stats['messages'],
         'sub' => $stats['unread'] > 0 ? $stats['unread'].' unread' : 'all read', 'color' => 'var(--text-3)'],
    ];
@endphp

{{-- ═════════════ KPI STRIP ═════════════ --}}
<div class="kpi-grid">
    @foreach ($kpis as $i => $kpi)
        @php $sp = $sparkline($spark[$kpi['key']]); @endphp
        <div class="kpi {{ $sp ? '' : 'kpi-flat' }}" style="--i:{{ $i }}; --series:{{ $kpi['color'] }}">
            <div class="kpi-top">
                <span class="kpi-label">{{ $kpi['label'] }}</span>
                <span class="kpi-ico">{{ $kpi['ico'] }}</span>
            </div>
            <div class="kpi-val" data-count="{{ $kpi['value'] }}">0</div>
            <div class="kpi-sub">{{ $kpi['sub'] }}</div>

            @if ($sp)
                <svg class="spark" viewBox="0 0 132 40" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        {{-- Fades out downward, so the filled area reads as the
                             tail of a wave rather than as a solid block. --}}
                        <linearGradient id="spark-{{ $kpi['key'] }}" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="{{ $kpi['color'] }}" stop-opacity="0.28"/>
                            <stop offset="1" stop-color="{{ $kpi['color'] }}" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path class="spark-wave" fill="url(#spark-{{ $kpi['key'] }})" d="{{ $sp['wave'] }}"/>
                    <path class="spark-line" pathLength="1" d="{{ $sp['line'] }}"/>
                </svg>
            @endif
        </div>
    @endforeach
</div>

{{-- ═════════════ GROWTH STREAM ═════════════ --}}
@php
    $sw = 780; $sh = 300;
    $padL = 46; $padR = 22; $padT = 22; $padB = 40;
    $plotW = $sw - $padL - $padR;
    $plotH = $sh - $padT - $padB;

    $layers = [
        ['key' => 'skills', 'name' => 'Skills', 'color' => $cat[0]],
        ['key' => 'projects', 'name' => 'Projects', 'color' => $cat[1]],
        ['key' => 'posts', 'name' => 'Posts', 'color' => $cat[2]],
    ];

    // Drop empty series before anything is plotted, so the layer list, the
    // legend, the tooltip rows and the aria-label all describe the same marks.
    $layers = array_values(array_filter(
        $layers,
        fn ($layer) => $series[$layer['key']]->last()['cumulative'] > 0
    ));

    $steps = $months->count();
    $sn = max(1, $steps - 1);
    $sx = fn ($i) => $padL + ($i / $sn) * $plotW;

    // Stack the layers by running a per-month total upward through them, so
    // each band sits on the one below and the outline is the portfolio total.
    $below = array_fill(0, $steps, 0);

    foreach ($layers as $li => $layer) {
        $bottom = $below;

        for ($i = 0; $i < $steps; $i++) {
            $below[$i] += $series[$layer['key']][$i]['cumulative'];
        }

        $layers[$li]['bottom'] = $bottom;
        $layers[$li]['top'] = $below;
        $layers[$li]['last'] = $series[$layer['key']]->last()['cumulative'];
    }

    $axisTop = (int) max(4, ceil((max($below) ?: 1) / 4) * 4);
    $sy = fn ($v) => $padT + (1 - $v / $axisTop) * $plotH;

    foreach ($layers as $li => $layer) {
        $topPts = []; $botPts = [];

        for ($i = 0; $i < $steps; $i++) {
            $topPts[] = [$sx($i), $sy($layer['top'][$i])];
            $botPts[] = [$sx($i), $sy($layer['bottom'][$i])];
        }

        $layers[$li]['band'] = $G::band($topPts, $botPts);
        $layers[$li]['edge'] = $G::smooth($topPts);

        // Direct label sits in the band's right end — but only where the band
        // is deep enough to hold it without the text being clipped.
        $endTop = end($topPts)[1];
        $endBot = end($botPts)[1];
        $layers[$li]['deep'] = ($endBot - $endTop) >= 20;
        $layers[$li]['labelY'] = ($endTop + $endBot) / 2 + 4;
    }

    $grandTotal = max($below);
@endphp

<div class="chart-row">
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Portfolio growth</h2>
                <div class="sub">
                    Running totals over the last {{ $steps }} months ·
                    <b>{{ $grandTotal }}</b> items in all
                </div>
            </div>
            @if (count($layers))
                <button type="button" class="table-toggle" data-table-toggle="growth-table">Show table</button>
            @endif
        </div>

        @if (! count($layers))
            <div class="empty">
                <div class="e-ico">◠</div>
                <p>Nothing added yet — this fills in as you publish.</p>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">+ Add your first project</a>
            </div>
        @else
        <div class="figure figure-stream">
            <svg viewBox="0 0 {{ $sw }} {{ $sh }}" role="img"
                 aria-label="Running totals for {{ collect($layers)->pluck('name')->map(fn ($n) => strtolower($n))->implode(' and ') }} over the last {{ $steps }} months, stacked. Total {{ $grandTotal }}.">

                {{-- Hairline grid, solid, one step off the surface --}}
                @foreach ([0, 0.25, 0.5, 0.75, 1] as $g)
                    @php $gy = round($padT + $g * $plotH, 1); @endphp
                    <line class="ax-grid" x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $sw - $padR }}" y2="{{ $gy }}"/>
                    <text class="ax-tick" x="{{ $padL - 10 }}" y="{{ $gy + 4 }}" text-anchor="end">
                        {{ (int) round($axisTop * (1 - $g)) }}
                    </text>
                @endforeach

                {{-- Bands bottom-up. The fill is a wash; the 2px edge carries
                     the identity, and the 5px surface stroke under it is what
                     opens the gap between neighbouring layers. --}}
                @foreach ($layers as $layer)
                    <path class="stream-band" style="fill:{{ $layer['color'] }}" d="{{ $layer['band'] }}"/>
                @endforeach

                @foreach ($layers as $layer)
                    <path class="stream-gap" pathLength="1" d="{{ $layer['edge'] }}"/>
                    <path class="stream-edge" pathLength="1" style="stroke:{{ $layer['color'] }}" d="{{ $layer['edge'] }}"/>
                @endforeach

                {{-- Direct labels: named in place, in ink, beside their own
                     band. Text never wears the series colour. --}}
                @foreach ($layers as $layer)
                    @if ($layer['deep'])
                        <text class="stream-label" x="{{ $sw - $padR - 10 }}" y="{{ round($layer['labelY'], 1) }}"
                              text-anchor="end">{{ $layer['name'] }} {{ $layer['last'] }}</text>
                    @endif
                @endforeach

                <line class="ax-cross" id="stream-cross" y1="{{ $padT }}" y2="{{ $sh - $padB }}"/>

                {{-- Hit areas span the full band height and are far wider than
                     any mark, so hovering never needs precision. --}}
                @foreach ($months as $i => $month)
                    <rect class="hit" tabindex="0" role="img"
                          aria-label="{{ $month['full'] }}: {{ collect($layers)->map(fn ($l) => $series[$l['key']][$i]['cumulative'].' '.strtolower($l['name']))->implode(', ') }}"
                          data-i="{{ $i }}"
                          data-x="{{ round($sx($i), 1) }}"
                          data-tip-key="{{ $month['full'] }}"
                          data-tip-rows="{{ collect($layers)->map(fn ($l) => $series[$l['key']][$i]['cumulative'])->implode('|') }}"
                          x="{{ round($sx($i) - $plotW / $sn / 2, 1) }}" y="{{ $padT }}"
                          width="{{ round($plotW / $sn, 1) }}" height="{{ $plotH }}"/>
                @endforeach

                @foreach ($months as $i => $month)
                    <text class="ax-tick" x="{{ round($sx($i), 1) }}" y="{{ $sh - 14 }}" text-anchor="middle">
                        {{ $month['label'] }}
                    </text>
                @endforeach
            </svg>
            <div class="chart-tip" data-rows="{{ collect($layers)->pluck('name')->implode('|') }}"
                 data-colors="{{ collect($layers)->pluck('color')->implode('|') }}"></div>
        </div>

        <div class="legend">
            @foreach ($layers as $layer)
                <div class="legend-item">
                    <span class="legend-dot" style="background:{{ $layer['color'] }}"></span>
                    <span class="legend-name">{{ $layer['name'] }}</span>
                    <span class="legend-val">{{ $layer['last'] }}</span>
                </div>
            @endforeach
        </div>

        <div hidden id="growth-table">
            <table class="data-table">
                <thead>
                    <tr><th>Month</th><th>Skills</th><th>Projects</th><th>Posts</th><th>Messages</th></tr>
                </thead>
                <tbody>
                @foreach ($months as $i => $month)
                    <tr>
                        <td>{{ $month['full'] }}</td>
                        <td>{{ $series['skills'][$i]['cumulative'] }}</td>
                        <td>{{ $series['projects'][$i]['cumulative'] }}</td>
                        <td>{{ $series['posts'][$i]['cumulative'] }}</td>
                        <td>{{ $series['messages'][$i]['cumulative'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <p class="table-note">Running totals at the end of each month.</p>
        </div>
        @endif
    </div>
</div>

{{-- ═════════════ RADAR · MIX · GAUGE ═════════════ --}}
<div class="chart-row three">

    {{-- Skills by category. One measure on every axis — count — so the shape
         is readable as one thing. Average proficiency would be a second scale
         on the same spokes, which is a dual axis by another name, so it lives
         in the tooltip and the table instead. --}}
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Skills by category</h2>
                <div class="sub">How many in each group</div>
            </div>
            <button type="button" class="table-toggle" data-table-toggle="radar-table">Show table</button>
        </div>

        @if ($skillsByCategory->count() < 3)
            {{-- A radar needs at least three spokes to enclose an area. --}}
            <div class="empty">
                <div class="e-ico">⚡</div>
                <p>{{ $skillsByCategory->isEmpty() ? 'No skills yet.' : 'Add a third category to plot the spread.' }}</p>
                <a href="{{ route('admin.skills.create') }}" class="btn btn-primary btn-sm">+ Add a skill</a>
            </div>
        @else
            @php
                $rcx = 160; $rcy = 152; $rMax = 94;
                $axes = $skillsByCategory->values();
                $step = 360 / $axes->count();
                $radarTop = (int) max(2, ceil($axes->max('count') / 2) * 2);

                $vertices = $axes->map(fn ($row, $i) => $G::polar($rcx, $rcy, $row['count'] / $radarTop * $rMax, $i * $step));
            @endphp

            <div class="figure figure-radar">
                <svg viewBox="0 0 320 304" role="img"
                     aria-label="Skill count per category across {{ $axes->count() }} categories">

                    {{-- Rings and spokes are hairline and recessive: they are
                         the scale, not the data. --}}
                    @foreach ([0.25, 0.5, 0.75, 1] as $g)
                        <polygon class="ax-grid" fill="none"
                                 points="{{ $axes->map(fn ($r, $i) => $G::polarXY($rcx, $rcy, $rMax * $g, $i * $step))->implode(' ') }}"/>
                    @endforeach

                    @foreach ($axes as $i => $row)
                        <line class="ax-grid" x1="{{ $rcx }}" y1="{{ $rcy }}"
                              x2="{{ explode(',', $G::polarXY($rcx, $rcy, $rMax, $i * $step))[0] }}"
                              y2="{{ explode(',', $G::polarXY($rcx, $rcy, $rMax, $i * $step))[1] }}"/>
                    @endforeach

                    <text class="ax-tick" x="{{ $rcx - 6 }}" y="{{ $rcy - $rMax + 14 }}" text-anchor="end">{{ $radarTop }}</text>

                    <g class="radar-shape">
                        <polygon class="radar-area" points="{{ $vertices->map(fn ($p) => round($p[0], 1).','.round($p[1], 1))->implode(' ') }}"/>
                    </g>

                    @foreach ($axes as $i => $row)
                        @php
                            [$vx, $vy] = $vertices[$i];
                            [$lx, $ly] = $G::polar($rcx, $rcy, $rMax + 22, $i * $step);
                            $sin = sin(deg2rad($i * $step));
                            $anchor = abs($sin) < 0.3 ? 'middle' : ($sin > 0 ? 'start' : 'end');
                        @endphp

                        <circle class="radar-dot" cx="{{ round($vx, 1) }}" cy="{{ round($vy, 1) }}" r="4.5"
                                tabindex="0" role="img"
                                aria-label="{{ $label($row['category']) }}: {{ $row['count'] }} skills, {{ $row['avg'] }} percent average"
                                data-tip-key="{{ $label($row['category']) }}"
                                data-tip-val="{{ $row['count'] }}"
                                data-tip-note="{{ $row['avg'] }}% average proficiency"
                                data-tx="{{ round($vx, 1) }}" data-ty="{{ round($vy, 1) }}"/>

                        <text class="radar-label" x="{{ round($lx, 1) }}" y="{{ round($ly + 4, 1) }}"
                              text-anchor="{{ $anchor }}">{{ $label($row['category']) }}</text>
                    @endforeach
                </svg>
                <div class="chart-tip"></div>
            </div>

            <div hidden id="radar-table">
                <table class="data-table">
                    <thead><tr><th>Category</th><th>Skills</th><th>Avg %</th></tr></thead>
                    <tbody>
                    @foreach ($axes as $row)
                        <tr><td>{{ $label($row['category']) }}</td><td>{{ $row['count'] }}</td><td>{{ $row['avg'] }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Proficiency mix — ordered levels, so a single-hue ramp rather than
         categorical colours. Three segments, part-to-whole at a glance. --}}
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Proficiency mix</h2>
                <div class="sub">How your skills are rated</div>
            </div>
        </div>

        @if ($levelMix->isEmpty())
            <div class="empty">
                <div class="e-ico">▦</div>
                <p>No skills to rate yet.</p>
            </div>
        @else
            @include('admin.partials.donut', [
                'rows' => $levelMix->map(fn ($r) => [
                    'name' => ucfirst($r['level']),
                    'count' => $r['count'],
                    'color' => $levelColor[$r['level']] ?? 'var(--ramp-2)',
                ])->all(),
                'cx' => 110, 'cy' => 110, 'rO' => 88, 'rI' => 60,
                'centerNum' => $stats['total_skills'],
                'centerCap' => 'skills',
                'aria' => 'Skills by proficiency level',
            ])
        @endif
    </div>

    {{-- One ratio against a limit — a meter, not a chart. The wave is the fill
         level; the number is the thing being read. --}}
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Average proficiency</h2>
                <div class="sub">Across all {{ $stats['total_skills'] }} skills</div>
            </div>
        </div>

        @php
            $pct = $stats['avg_percentage'];
            $gcx = 100; $gcy = 100; $gr = 78;
            // Water level inside the circle, measured from its top edge.
            $level = $gcy + $gr - ($pct / 100) * ($gr * 2);
            $strongest = $topSkills->first();
        @endphp

        <div class="figure figure-gauge">
            <svg viewBox="0 0 200 200" role="img"
                 aria-label="Average skill proficiency {{ $pct }} percent">
                <defs>
                    <clipPath id="gauge-clip">
                        <circle cx="{{ $gcx }}" cy="{{ $gcy }}" r="{{ $gr - 4 }}"/>
                    </clipPath>
                </defs>

                <circle class="gauge-well" cx="{{ $gcx }}" cy="{{ $gcy }}" r="{{ $gr - 4 }}"/>

                {{-- Two sine runs at different phases and speeds; neither is a
                     plotted value, they are the surface of the fill whose
                     HEIGHT is the value. --}}
                <g clip-path="url(#gauge-clip)">
                    <g class="gauge-water" style="--rise:{{ round(($pct / 100) * $gr * 2, 1) }}px">
                        <path class="gauge-wave gauge-wave-b"
                              d="{{ $G::sine(-200, 400, $level + 3, 7, 150, 1.9, 190) }}"/>
                        <path class="gauge-wave gauge-wave-a"
                              d="{{ $G::sine(-200, 400, $level, 6, 200, 0, 190) }}"/>
                    </g>
                </g>

                <circle class="gauge-rim" cx="{{ $gcx }}" cy="{{ $gcy }}" r="{{ $gr - 4 }}" fill="none"/>

                <text class="gauge-num" x="{{ $gcx }}" y="{{ $gcy + 6 }}" text-anchor="middle"
                      data-count="{{ $pct }}" data-suffix="%">0%</text>
                <text class="gauge-cap" x="{{ $gcx }}" y="{{ $gcy + 26 }}" text-anchor="middle">average</text>
            </svg>
        </div>

        @if ($strongest)
            <div class="legend" style="justify-content:center">
                <div class="legend-item">
                    <span class="legend-dot" style="background:var(--ramp-3)"></span>
                    <span class="legend-name">Strongest</span>
                    <span class="legend-val">{{ $strongest->name }} · {{ $strongest->percentage }}%</span>
                </div>
            </div>
        @endif
    </div>
</div>

{{-- ═════════════ ACTIVITY + PROJECT MIX ═════════════ --}}
<div class="chart-row split">

    <div class="card">
        <div class="card-head">
            <div>
                <h2>Recent activity</h2>
                <div class="sub">Newest first, across projects, posts and testimonials</div>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost btn-sm">Projects</a>
        </div>

        @forelse ($recentActivity as $item)
            <a href="{{ $item['url'] }}" class="feed-row">
                <span class="feed-ico feed-{{ $item['kind'] }}">{{ $item['icon'] }}</span>
                <span class="feed-body">
                    <span class="feed-title">{{ $item['title'] }}</span>
                    <span class="feed-meta">
                        <span class="cat-tag">{{ $label($item['meta']) }}</span>
                        <span>{{ $item['at']?->diffForHumans() }}</span>
                    </span>
                </span>
                @if ($item['flag'])
                    <span class="badge">{{ $item['flag'] }}</span>
                @endif
            </a>
        @empty
            <div class="empty">
                <div class="e-ico">◧</div>
                <p>Nothing added yet.</p>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">+ Add your first project</a>
            </div>
        @endforelse
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2>Projects by category</h2>
                <div class="sub">{{ $stats['total_projects'] }} in total</div>
            </div>
        </div>

        @if ($projectsByCategory->isEmpty())
            <div class="empty">
                <div class="e-ico">◧</div>
                <p>Nothing to chart yet.</p>
            </div>
        @else
            @include('admin.partials.donut', [
                'rows' => $projectsByCategory->values()->map(fn ($r, $i) => [
                    'name' => $label($r['category']),
                    'count' => $r['count'],
                    // Identity follows the category's own slot, so adding a
                    // category never repaints the ones already there.
                    'color' => $cat[$i % count($cat)],
                ])->all(),
                'cx' => 96, 'cy' => 96, 'rO' => 76, 'rI' => 50,
                'centerNum' => $stats['total_projects'],
                'centerCap' => 'projects',
                'aria' => 'Projects by category',
            ])
        @endif
    </div>
</div>

{{-- ═════════════ STRONGEST SKILLS ═════════════ --}}
@if ($topSkills->isNotEmpty())
    @php $dialCirc = 2 * M_PI * 30; @endphp

    <div class="chart-row">
        <div class="card">
            <div class="card-head">
                <div>
                    <h2>Strongest skills</h2>
                    <div class="sub">Your {{ $topSkills->count() }} highest-rated, each against 100%</div>
                </div>
                <a href="{{ route('admin.skills.index') }}" class="btn btn-ghost btn-sm">All skills</a>
            </div>

            {{-- One measure, one colour on every dial. Colouring each by its own
                 value would double-encode the arc length as hue. --}}
            <div class="dial-grid">
                @foreach ($topSkills as $skill)
                    <div class="dial">
                        <svg viewBox="0 0 76 76" role="img"
                             aria-label="{{ $skill->name }}: {{ $skill->percentage }} percent">
                            <circle class="dial-track" cx="38" cy="38" r="30" fill="none" stroke-width="7"/>
                            <circle class="dial-fill" cx="38" cy="38" r="30" fill="none" stroke-width="7"
                                    stroke-dasharray="{{ round($dialCirc, 2) }}"
                                    stroke-dashoffset="{{ round($dialCirc, 2) }}"
                                    data-target="{{ round($dialCirc * (1 - $skill->percentage / 100), 2) }}"/>
                            <text class="dial-num" x="38" y="42" text-anchor="middle">{{ $skill->percentage }}</text>
                        </svg>
                        <div class="dial-name">{{ $skill->icon }} {{ $skill->name }}</div>
                        <div class="dial-cap">{{ $label($skill->category) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

@endsection

@push('scripts')
<script>
/* ═══════════════════════════════════════════════════════
   DASHBOARD FIGURES
   Everything is already drawn at its final value in the
   markup. This only animates from a start state and adds
   the hover layer, so the page is correct without it.
═══════════════════════════════════════════════════════ */
(function () {
    'use strict';

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ── count up ─────────────────────────────────────── */
    const countUp = (el) => {
        const target = parseInt(el.dataset.count, 10) || 0;
        const suffix = el.dataset.suffix || '';

        if (reduced || target === 0) {
            el.textContent = target + suffix;
            return;
        }

        const dur = 900, start = performance.now();
        const step = (now) => {
            const t = Math.min(1, (now - start) / dur);
            // ease-out cubic, so it decelerates into the final number
            el.textContent = Math.round(target * (1 - Math.pow(1 - t, 3))) + suffix;
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    /* ── play a card when it scrolls into view ─────────── */
    const play = (root) => {
        root.querySelectorAll('[data-count]').forEach(countUp);
        root.querySelectorAll('.spark, .stream-band, .stream-edge, .radar-shape, .donut-seg, .gauge-water')
            .forEach((el) => el.classList.add('on'));

        root.querySelectorAll('.dial-fill').forEach((el, i) => {
            setTimeout(() => { el.style.strokeDashoffset = el.dataset.target; }, reduced ? 0 : i * 80);
        });
    };

    const cards = document.querySelectorAll('.card, .kpi-grid');

    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (!e.isIntersecting) return;
                play(e.target);
                io.unobserve(e.target);
            });
        }, { threshold: 0.15 });
        cards.forEach((c) => io.observe(c));
    } else {
        cards.forEach(play);
    }

    /* ── tooltips ──────────────────────────────────────
       Built with textContent from discrete fields, never
       from a markup blob: every label is admin-typed text.
    ─────────────────────────────────────────────────── */
    const row = (name, value, color) => {
        const line = document.createElement('div');
        line.className = 'tip-row';

        if (color) {
            const dot = document.createElement('span');
            dot.className = 'tip-dot';
            dot.style.background = color;
            line.appendChild(dot);
        }

        const key = document.createElement('span');
        key.className = 't-key';
        key.textContent = name;
        line.appendChild(key);

        const val = document.createElement('span');
        val.className = 't-val';
        val.textContent = value;
        line.appendChild(val);

        return line;
    };

    // Map viewBox units to on-screen pixels for the HTML tooltip.
    const place = (tip, svg, vx, vy) => {
        const box = svg.getBoundingClientRect();
        const vb = svg.viewBox.baseVal;
        tip.style.left = (vx * (box.width / vb.width)) + 'px';
        tip.style.top = (vy * (box.height / vb.height)) + 'px';
    };

    document.querySelectorAll('.figure').forEach((figure) => {
        const tip = figure.querySelector('.chart-tip');
        const svg = figure.querySelector('svg');
        if (!tip || !svg) return;

        const names = (tip.dataset.rows || '').split('|').filter(Boolean);
        const colors = (tip.dataset.colors || '').split('|');
        const cross = figure.querySelector('.ax-cross');

        const show = (el) => {
            tip.textContent = '';

            const head = document.createElement('div');
            head.className = 't-head';
            head.textContent = el.dataset.tipKey || '';
            tip.appendChild(head);

            if (el.dataset.tipRows) {
                // A stacked point: one line per series, in plotting order.
                el.dataset.tipRows.split('|').forEach((v, i) => {
                    tip.appendChild(row(names[i] || '', v, colors[i]));
                });
            } else {
                tip.appendChild(row('', el.dataset.tipVal || '', null));

                if (el.dataset.tipNote) {
                    const note = document.createElement('div');
                    note.className = 't-note';
                    note.textContent = el.dataset.tipNote;
                    tip.appendChild(note);
                }
            }

            const vx = parseFloat(el.dataset.tx || el.dataset.x || 0);
            const vy = parseFloat(el.dataset.ty || 0) || svg.viewBox.baseVal.height * 0.3;

            place(tip, svg, vx, vy);
            tip.classList.add('on');

            if (cross && el.dataset.x) {
                cross.setAttribute('x1', el.dataset.x);
                cross.setAttribute('x2', el.dataset.x);
                cross.classList.add('on');
            }

            el.classList.add('hot');
        };

        const hide = (el) => {
            tip.classList.remove('on');
            if (cross) cross.classList.remove('on');
            el.classList.remove('hot');
        };

        figure.querySelectorAll('[data-tip-key]').forEach((el) => {
            el.addEventListener('mouseenter', () => show(el));
            el.addEventListener('mouseleave', () => hide(el));
            // Keyboard focus shows exactly what hover shows.
            el.addEventListener('focus', () => show(el));
            el.addEventListener('blur', () => hide(el));
        });
    });

    /* ── table view toggles ────────────────────────────── */
    document.querySelectorAll('[data-table-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = document.getElementById(btn.dataset.tableToggle);
            if (!panel) return;

            panel.hidden = !panel.hidden;
            btn.textContent = panel.hidden ? 'Show table' : 'Hide table';
            btn.setAttribute('aria-expanded', String(!panel.hidden));
        });
    });
})();
</script>
@endpush
