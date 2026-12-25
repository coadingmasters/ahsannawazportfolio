@extends('admin.layout')

@section('title', 'Dashboard')
@section('heading')
Welcome back, <em class="ash-hand">Ahsan.</em>
@endsection
@section('crumb', 'Here’s what’s happening with your portfolio today.')

@php
    use App\Http\Controllers\Admin\DashboardController as Dash;
    use App\Support\Stats;

    $link = fn (array $set) => route('admin.dashboard', array_merge(['days' => $days, 'chart' => $span], $set));
    $against = $days === 1 ? 'yesterday' : "last {$days} days";
    $short = fn (int $n) => $n >= 1000 ? rtrim(rtrim(number_format($n / 1000, 1), '0'), '.').'K' : (string) $n;
    $colours = ['#a30f34', '#e0a84a', '#d2703a', '#5a0a2c', '#f0c47e', '#8a4a1c'];

    // The scale of the big chart ends on a round number.
    $most = max(4, $traffic->max('visitors'), $traffic->max('projects'));
    $unit = 10 ** floor(log10($most / 4));
    $tick = collect([1, 2, 2.5, 5, 10])->map(fn ($n) => $n * $unit)->first(fn ($n) => $n * 4 >= $most && $n == floor($n)) ?? ceil($most / 4);
    $scale = $tick * 4;
    $wide = 1000 / max(1, $traffic->count() - 1);
    $curve = fn (string $key) => $traffic->map(fn ($s, $i) => [round($i * $wide, 1), round(400 - $s[$key] / $scale * 400, 1)])->all();
    $every = (int) ceil($traffic->count() / 7);
    $seen = $since !== null;
@endphp

@section('tools')
    <div class="ash-live" data-part="live"><span class="on"><i></i> LIVE</span><span>Real-time updates</span></div>
    <nav class="ash-range" data-part="range" aria-label="Period">
        @foreach (Stats::RANGES as $n => $name)
            <a href="{{ $link(['days' => $n]) }}" data-live class="{{ $days === $n ? 'on' : '' }}" @if ($days === $n) aria-current="true" @endif>{{ $name }}</a>
        @endforeach
    </nav>
@endsection

@section('content')
<div class="ash-board">

    {{-- ── Four numbers ── --}}
    <section class="ash-kpis" data-part="kpis" aria-label="Main numbers">
        <x-kpi icon="people" name="Website Visitors" :value="$cards['visitors']['value']" :line="$cards['visitors']['line']" href="#traffic"><x-trend :value="$cards['visitors']['change']" :against="$against"/></x-kpi>
        <x-kpi icon="eyes" name="Project Views" tone="gold" :value="$cards['projects']['value']" :line="$cards['projects']['line']" href="#projects"><x-trend :value="$cards['projects']['change']" :against="$against"/></x-kpi>
        <x-kpi icon="mailo" name="New Messages" :value="$cards['messages']['value']" :line="$cards['messages']['line']" :href="route('admin.messages.index')"><x-trend :value="$cards['messages']['change']" :against="$against"/></x-kpi>
        <x-kpi icon="people" name="Newsletter Subscribers" tone="gold" :value="$cards['readers']['value']" :line="$cards['readers']['line']" :href="route('admin.subscribers.index')">
            @if ($cards['readers']['new'])
                <strong><x-ai n="star"/> +{{ $cards['readers']['new'] }} new</strong><span class="soft">{{ $days === 1 ? 'today' : "in {$days} days" }}</span>
            @else
                <span class="soft">Nobody new {{ $days === 1 ? 'today' : "in {$days} days" }}</span>
            @endif
        </x-kpi>
    </section>

    <div class="ash-row a">
        {{-- ── Traffic ── --}}
        <section class="ash-card ash-traffic" id="traffic" data-part="traffic">
            <header>
                <div>
                    <h2>Website Traffic <span class="ash-chip"><i></i> Real-Time</span></h2>
                    <p>{{ $seen ? 'Live overview of your portfolio activity' : 'The counter is new. Your first visitors show here soon.' }}</p>
                </div>
                <div class="right">
                    <ul class="ash-key"><li style="--c:#7c0523">Visitors</li><li style="--c:#d99a34">Project Views</li></ul>
                    <details class="ash-pop ash-pick">
                        <summary><x-ai n="date"/> {{ Dash::SPANS[$span] }} <x-ai n="down"/></summary>
                        <div class="ash-drop">
                            @foreach (Dash::SPANS as $key => $name)
                                <a href="{{ $link(['chart' => $key]) }}" data-live class="{{ (string) $key === $span ? 'on' : '' }}">{{ $name }}</a>
                            @endforeach
                        </div>
                    </details>
                </div>
            </header>
            <div class="ash-plot" data-steps="{{ $traffic->values()->toJson() }}" data-scale="{{ $scale }}" tabindex="0" role="img" aria-label="{{ Dash::SPANS[$span] }}: {{ $traffic->sum('projects') }} project views. Use the arrow keys to read each step.">
                @for ($i = 0; $i <= 4; $i++)
                    <span class="y" style="top:{{ 100 - $i * 25 }}%"><b>{{ $short((int) ($tick * $i)) }}</b></span>
                @endfor
                <svg viewBox="0 0 1000 400" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="tv" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#8c0b2d" stop-opacity=".8"/><stop offset="1" stop-color="#e8a08a" stop-opacity=".12"/></linearGradient>
                        <linearGradient id="tp" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e0a84a" stop-opacity=".6"/><stop offset="1" stop-color="#f3cf95" stop-opacity=".08"/></linearGradient>
                    </defs>
                    <path class="fill" d="{{ \App\Support\Chart::smooth($curve('visitors')) }} L1000 400 L0 400Z" fill="url(#tv)"/>
                    <path class="fill" d="{{ \App\Support\Chart::smooth($curve('projects')) }} L1000 400 L0 400Z" fill="url(#tp)"/>
                    <path class="edge" pathLength="1" d="{{ \App\Support\Chart::smooth($curve('visitors')) }}" stroke="#8c0b2d"/>
                    <path class="edge" pathLength="1" d="{{ \App\Support\Chart::smooth($curve('projects')) }}" stroke="#d99a34"/>
                </svg>
                @foreach ($traffic as $i => $step)
                    @if ($i % $every === 0 && $i < $traffic->count() - ceil($every / 2) || $loop->last)
                        <span class="x {{ $loop->first ? 'first' : ($loop->last ? 'last' : '') }}" style="left:{{ $i * $wide / 10 }}%">{{ $loop->last ? ($span === '24' ? 'Now' : 'Today') : $step['label'] }}</span>
                    @endif
                @endforeach
                <span class="spot"></span>
                <div class="tip" aria-live="polite"></div>
            </div>
        </section>

        {{-- ── Live now ── --}}
        <section class="ash-card ash-now" data-part="now">
            <h2><span class="ash-pulse"></span> Live Now</h2>
            <p>Visitors online now</p>
            <div class="ash-online {{ $online ? 'busy' : '' }}">
                <x-ring :parts="[[72, '#8c0b2d'], [28, '#dfa755']]" width="11"/>
                <div><b>{{ $online }}</b><span>{{ $online === 1 ? 'Visitor' : 'Visitors' }} Online</span><em>Live</em></div>
            </div>
            <h3>Top Pages</h3>
            <ul class="ash-bars">
                @forelse ($pages as $row)
                    <li><x-ai :n="match ($row['name']) { 'Home' => 'home', 'Projects', 'Case studies' => 'foldero', 'Contact' => 'mailo', 'Blog', 'Articles' => 'doco', default => 'page' }"/><span>{{ $row['name'] }}</span><i style="--w:{{ $row['share'] }}%"><b>{{ $row['share'] }}%</b></i><em>{{ number_format($row['count']) }}</em></li>
                @empty
                    <li class="none">No visits in this period yet.</li>
                @endforelse
            </ul>
            <h3>Top Countries</h3>
            <ul class="ash-bars">
                @forelse ($countries as $row)
                    <li><x-flag :c="$row['code']"/><span data-country="{{ $row['code'] }}">{{ $row['country'] }}</span><i style="--w:{{ $row['share'] }}%"><b>{{ $row['share'] }}%</b></i><em>{{ number_format($row['count']) }}</em></li>
                @empty
                    <li class="none">No visits in this period yet.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <div class="ash-row b">
        {{-- ── Sources ── --}}
        <section class="ash-card" id="sources" data-part="sources">
            <header>
                <div><h2>Traffic Sources</h2><p>Where visitors come from</p></div>
                @if ($days !== 30)
                    <a class="go" href="{{ $link(['days' => 30]) }}" data-live>30 days <x-ai n="arrow"/></a>
                @endif
            </header>
            <div class="ash-donut">
                <div class="wheel">
                    <x-ring :parts="$sources->map(fn ($s, $i) => [$s['count'] / max(1, $sources->sum('count')) * 100, $colours[$i]])->all()"/>
                    <div><b>{{ $short($cards['visitors']['value']) }}</b><span>{{ $cards['visitors']['value'] === 1 ? 'Visitor' : 'Visitors' }}</span></div>
                </div>
                <ul>
                    @forelse ($sources as $i => $row)
                        <li style="--c:{{ $colours[$i] }}"><span>{{ $row['name'] }}</span><b>{{ $row['share'] }}%</b></li>
                    @empty
                        <li class="none">Google, LinkedIn, Upwork and others show here with the first visits.</li>
                    @endforelse
                </ul>
            </div>
        </section>

        {{-- ── Funnel ── --}}
        <section class="ash-card" data-part="funnel">
            <header>
                <div><h2>Enquiries Funnel</h2><p>Visitor to message journey</p></div>
                <a class="go" href="{{ route('admin.messages.index') }}">Messages <x-ai n="arrow"/></a>
            </header>
            <ol class="ash-funnel">
                @foreach ($funnel as $i => $row)
                    <li class="s{{ $i }}"><span>{{ $row['name'] }}</span><i style="--w:{{ $row['share'] }}%"><b class="{{ $row['share'] < 25 ? 'out' : '' }}">{{ number_format($row['count']) }}</b></i><em>{{ $row['share'] }}%</em></li>
                @endforeach
            </ol>
        </section>

        {{-- ── Blog ── --}}
        <section class="ash-card ash-blog" data-part="blog">
            <header>
                <div><h2>Blog Performance</h2><p>Article views, last 7 days</p></div>
                <span class="ash-chip big">{{ $blog['change'] === null ? number_format($blog['total']).' '.Str::plural('view', $blog['total']) : ($blog['change'] > 0 ? '+' : '').$blog['change'].'%' }}</span>
            </header>
            @php
                $peak = max(1, $blog['steps']->max('count'), $blog['before']->max());
                $path = fn ($list) => \App\Support\Chart::smooth($list->values()->map(fn ($n, $i) => [round(35.7 + $i * 71.4, 1), round(96 - $n / $peak * 84, 1)])->prepend([0, round(96 - $list->first() / $peak * 84, 1)])->push([500, round(96 - $list->last() / $peak * 84, 1)])->all());
            @endphp
            <div class="ash-mini">
                <svg viewBox="0 0 500 100" preserveAspectRatio="none" role="img" aria-label="{{ $blog['steps']->map(fn ($s) => $s['label'].' '.$s['count'])->implode(', ') }}">
                    <defs><linearGradient id="bl" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#a30f34" stop-opacity=".55"/><stop offset=".6" stop-color="#a30f34" stop-opacity=".45"/><stop offset="1" stop-color="#e0a84a" stop-opacity=".6"/></linearGradient></defs>
                    <path class="fill" d="{{ $path($blog['steps']->pluck('count')) }} L500 100 L0 100Z" fill="url(#bl)"/>
                    <path class="edge" pathLength="1" d="{{ $path($blog['before']) }}" stroke="#e0a84a"/>
                    <path class="edge" pathLength="1" d="{{ $path($blog['steps']->pluck('count')) }}" stroke="#8c0b2d"/>
                </svg>
                <div>@foreach ($blog['steps'] as $step)<span title="{{ $step['count'] }} {{ Str::plural('view', $step['count']) }}">{{ $step['label'] }}</span>@endforeach</div>
            </div>
            @forelse ($blog['top'] as $post)
                <div class="ash-post">
                    <span class="tile"><x-ai n="doc"/></span>
                    <p>@if ($loop->first)<b>{{ $post['views'] ? 'Top Article' : 'Newest Article' }}</b>@endif{{ $post['title'] }}</p>
                    <em>{{ $short($post['views']) }} {{ Str::plural('view', $post['views']) }}</em>
                    <a href="{{ $post['url'] }}" target="_blank" rel="noopener" aria-label="View {{ $post['title'] }}">View</a>
                </div>
            @empty
                <p class="none">No article is published yet. <a href="{{ route('admin.posts.create') }}">Write the first one</a></p>
            @endforelse
        </section>
    </div>

    <div class="ash-row c">
        {{-- ── Projects ── --}}
        <section class="ash-card ash-projects" id="projects" data-part="projects">
            <header>
                <div class="with-ico"><x-ai n="star"/><div><h2>Projects</h2><p>Manage your live portfolio projects.</p></div></div>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><x-ai n="plus"/> Add New Project</a>
            </header>
            @if ($projects->isEmpty())
                <p class="none">Your website shows the starter projects. <a href="{{ route('admin.projects.index') }}">Open Projects</a> to copy them here and edit them.</p>
            @else
                @php $high = max(1, $projectViews->max() ?? 1); @endphp
                <div class="table-wrap">
                    <table class="ash-table">
                        <thead><tr><th>Project</th><th>Views</th><th>Share</th><th>State</th><th>Actions</th></tr></thead>
                        <tbody>
                        @foreach ($projects as $project)
                            @php $views = $projectViews[$project->slug] ?? 0; @endphp
                            <tr>
                                <td><a class="pro" href="{{ route('admin.projects.edit', $project) }}">
                                    @if ($pic = $project->image_url ?? $project->logo_url)<img src="{{ $pic }}" alt="" loading="lazy">@else<span class="no"><x-ai n="foldero"/></span>@endif
                                    <span><b>{{ $project->title }}</b><small>{{ $project->type['name'] ?? '' }}</small></span></a></td>
                                <td>{{ number_format($views) }}</td>
                                <td><i class="ash-bar {{ $loop->index % 2 ? 'gold' : '' }}" style="--w:{{ round($views / $high * 100) }}%"></i></td>
                                <td><span class="ash-state {{ $project->is_active ? '' : 'off' }}">{{ ! $project->is_active ? 'Hidden' : ($project->is_featured ? 'Featured' : 'Published') }}</span></td>
                                <td><div class="acts">
                                    <button type="button" class="toggle {{ $project->is_active ? 'on' : '' }}" data-toggle-url="{{ route('admin.projects.toggle', $project) }}" role="switch" aria-checked="{{ $project->is_active ? 'true' : 'false' }}" aria-label="Show {{ $project->title }} on the website"></button>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" data-confirm="Delete <b>{{ $project->title }}</b>? This cannot be undone.">
                                        @csrf @method('DELETE')
                                        <button class="ash-del" aria-label="Delete {{ $project->title }}"><x-ai n="trash"/></button>
                                    </form>
                                </div></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- ── Activity ── --}}
        <section class="ash-card ash-feed" data-part="feed">
            <h2>Recent Activity</h2>
            <span class="ash-tagline"><i></i> Live Feed</span>
            <p>Latest updates across your portfolio.</p>
            <ol>
                @foreach ($activity as $row)
                    <li><x-ai :n="['mail' => 'mailo', 'doc' => 'doco', 'folder' => 'foldero', 'people' => 'peopleo', 'gear' => 'gearo'][$row['icon']]"/>
                        <a href="{{ $row['url'] }}"><b>{{ $row['title'] }}</b><small>{{ $row['text'] }}</small></a>
                        <time class="{{ $row['new'] ? 'new' : '' }}" datetime="{{ $row['at']->toIso8601String() }}">{{ $row['at']->diffForHumans(['short' => true]) }}</time></li>
                @endforeach
            </ol>
        </section>

        {{-- ── Health ── --}}
        <section class="ash-card ash-health" id="health" data-part="health">
            @php $good = ($certificate === null || $certificate > 7) && ($speed === null || $speed < 4); @endphp
            <h2>System Health</h2>
            <span class="ash-tagline {{ $good ? '' : 'bad' }}"><i></i> {{ $good ? 'Everything works' : 'Please look at the values below' }}</span>
            <div class="ash-gauges">
                <div><span><x-gauge :share="100"/><b>On</b><x-ai n="tick"/></span><h3>Website</h3><p>Site and database answer</p></div>
                <div><span><x-gauge :share="$certificate === null ? 0 : min(100, $certificate / 90 * 100)" colour="#cf942f"/><b>{{ $certificate ?? '–' }}</b><x-ai n="lock"/></span><h3>SSL</h3><p>{{ $certificate === null ? 'Not checked here' : 'days left, renews itself' }}</p></div>
                <div><span><x-gauge :share="$speed === null ? 0 : max(8, 100 - $speed * 14)" :colour="$speed !== null && $speed >= 4 ? '#b91c1c' : '#a8571f'"/><b>{{ $speed === null ? '–' : $speed.'s' }}</b><x-ai n="clock"/></span><h3>Page Speed</h3><p>{{ $speed === null ? 'Waits for visitors' : 'to load, last 7 days' }}</p></div>
            </div>
            <div class="ash-backup">
                <p><span>Database copies</span><b>{{ $backup ? $backup['count'].' kept' : 'None here' }}</b></p>
                <i class="ash-bar" style="--w:{{ $backup ? min(100, $backup['count'] * 10) : 0 }}%"></i>
                <small>{{ $backup ? 'Last copy '.$backup['at']->diffForHumans() : 'Each update of the live site makes one' }}</small>
            </div>
        </section>
    </div>

    <h2 class="ash-quick-title"><span>Quick Actions</span></h2>
    <section class="ash-quick" data-part="quick" aria-label="Quick actions">
        <a href="{{ route('admin.projects.create') }}"><x-ai n="layers"/><span><b>Add Project</b><small>Create a new portfolio project.</small></span><i><x-ai n="arrow"/></i></a>
        <a href="{{ route('admin.posts.create') }}" class="gold"><x-ai n="doco"/><span><b>Add Article</b><small>Share knowledge with your audience.</small></span></a>
        <a href="{{ route('admin.messages.index') }}"><x-ai n="mailo"/><span><b>View Messages</b><small>{{ $unread ? "You have {$unread} unread ".Str::plural('message', $unread).'.' : 'Everything is read.' }}</small></span>@if ($unread)<em>{{ $unread }}</em>@endif</a>
        <a href="{{ route('admin.settings.index') }}" class="gold"><x-ai n="gearo"/><span><b>Site Settings</b><small>Control your portfolio preferences.</small></span></a>
    </section>

    <p class="ash-foot">{{ $seen ? 'Visits are counted since '.$since->format('j F Y').', without cookies.' : 'Visits are counted from now on, without cookies.' }} Your own visits do not count while you are signed in.</p>
</div>
@endsection
