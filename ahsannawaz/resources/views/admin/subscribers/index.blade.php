@extends('admin.layout')

@section('title', 'Newsletter')
@section('kick', 'Newsletter')
@section('heading')Newsletter <em class="ash-hand">Management</em>@endsection
@section('crumb', 'One practical email a week.')
@section('find', 'Search projects, articles, messages...')

@php
    $here = fn (array $change = [], string $to = '') => route('admin.subscribers.index', array_filter($change + request()->only('find', 'state', 'source', 'months', 'all'), fn ($v) => $v !== null && $v !== '')).$to;
    $local = fn ($date) => $date?->copy()->setTimezone(config('stats.timezone'));
    $new = $growth->last()['new'];
    $before = $growth->count() > 1 ? $growth[$growth->count() - 2] : null;
    $change = fn (int $now, ?int $old) => $old ? round(($now - $old) / $old * 100, 1) : null;
    $places = config('newsletter.sources');
    $colours = ['#8c0b2d', '#dfa755', '#4a0416', '#c97a3a', '#efcf9c'];
    $steps = $growth->map(fn ($m) => ['visitors' => $m['total'], 'projects' => $m['new'], 'full' => $m['full']]);
    $most = max(4, $growth->max('total'), $growth->max('new'));
    $unit = 10 ** floor(log10($most / 4));
    $tick = collect([1, 2, 2.5, 5, 10])->map(fn ($n) => $n * $unit)->first(fn ($n) => $n * 4 >= $most && $n == floor($n)) ?? ceil($most / 4);
    $scale = $tick * 4;
    $wide = 1000 / ($growth->count() - 1);
    $curve = fn (string $key) => App\Support\Chart::smooth($growth->map(fn ($m, $i) => [round($i * $wide, 1), round(400 - $m[$key] / $scale * 400, 1)])->all());
    $states = ['draft' => 'Draft', 'scheduled' => 'Scheduled', 'sending' => 'Sending', 'sent' => 'Sent', 'stopped' => 'Stopped'];
    $isAuto = $edit->status === 'auto';
    $autoName = $isAuto ? config("newsletter.automations.{$edit->kind}.0") : null;
    $picked = old('post_id', $edit->post_id);
@endphp

@section('actions')
    @if ($active)<a href="{{ route('admin.subscribers.export') }}" class="btn btn-primary"><x-ai n="load"/> Export Subscribers</a>@endif
    <a href="{{ route('admin.subscribers.index') }}#form" class="btn btn-gold"><x-ai n="plus"/> Create Campaign</a>
@endsection

@section('content')
<div class="ash-board nw">
    @unless ($ready)
        <p class="wk-note"><x-ai n="info"/> <span><b>Sending is not switched on yet.</b> You can write and save emails now. To send them, add your mailbox once under Settings.</span> <a class="go" href="{{ route('admin.settings.index') }}#mail">Add my mailbox <x-ai n="arrow"/></a></p>
    @endunless
    @if ($busy)
        <div class="ash-card nw-busy" data-work="{{ route('admin.subscribers.work') }}" data-all="{{ $busy->sent_count + $busy->wait_count + $busy->fail_count }}">
            <x-ai n="send"/><div><b>Sending “{{ $busy->subject }}”</b><p><span id="nw-done">{{ $busy->sent_count }}</span> of {{ $busy->sent_count + $busy->wait_count + $busy->fail_count }} sent. <span id="nw-say">{{ $paused ? 'The mail server is busy, the next try is in some minutes.' : 'It goes a few at a time. You can close this page, it goes on with the visits to your website.' }}</span></p><i class="ash-bar" style="--w:{{ round($busy->sent_count / max(1, $busy->sent_count + $busy->wait_count + $busy->fail_count) * 100) }}%"></i></div>
            <form method="POST" action="{{ route('admin.campaigns.stop', $busy) }}" data-ask="Stop sending? People who did not get it yet will not get it." data-yes="Yes, stop">@csrf<button class="btn btn-ghost">Stop</button></form>
        </div>
    @endif

    <section class="ash-kpis low" aria-label="Numbers">
        <x-kpi icon="people" name="Subscribers" :value="$active" :line="$growth->pluck('total')->all()" href="#people"><x-trend :value="$change($growth->last()['total'], $before['total'] ?? null)" against="last month"/></x-kpi>
        <x-kpi icon="date" name="New This Month" tone="gold" :value="$new" :line="$growth->pluck('new')->all()" href="#growth"><x-trend :value="$change($new, $before['new'] ?? null)" against="last month"/></x-kpi>
        <x-kpi icon="mailo" name="Open Rate" :value="$rates['open']['value'] === null ? '–' : $rates['open']['value'].'%'" :line="$rates['open']['line']" href="#campaigns"><span class="soft">{{ $rates['open']['value'] === null ? 'No email sent yet' : 'Of all sent emails' }}</span></x-kpi>
        <x-kpi icon="point" name="Click Rate" tone="gold" :value="$rates['click']['value'] === null ? '–' : $rates['click']['value'].'%'" :line="$rates['click']['line']" href="#campaigns"><span class="soft">{{ $rates['click']['value'] === null ? 'No email sent yet' : 'Of all sent emails' }}</span></x-kpi>
    </section>

    <div class="nw-two">
        <div class="nw-col">
            {{-- ── Growth ── --}}
            <section class="ash-card nw-grow" id="growth" aria-labelledby="g-t">
                <header>
                    <div><h2 id="g-t">Subscriber Growth</h2><p>Total subscribers over time</p></div>
                    <div class="right">
                        <ul class="ash-key"><li style="--c:#7c0523">Subscribers</li><li style="--c:#d99a34">New</li></ul>
                        <details class="ash-pop ash-pick"><summary><x-ai n="date"/> Last {{ $months }} Months <x-ai n="down"/></summary>
                            <div class="ash-drop">@foreach ([3, 6, 12] as $n)<a href="{{ $here(['months' => $n], '#growth') }}" class="{{ $n === $months ? 'on' : '' }}">Last {{ $n }} Months</a>@endforeach</div></details>
                    </div>
                </header>
                <div class="ash-plot" data-names="Subscribers|New in this month" data-steps="{{ $steps->toJson() }}" data-scale="{{ $scale }}" tabindex="0" role="img" aria-label="{{ $active }} subscribers now. Use the arrow keys to read each month.">
                    @for ($i = 0; $i <= 4; $i++)<span class="y" style="top:{{ 100 - $i * 25 }}%"><b>{{ number_format($tick * $i) }}</b></span>@endfor
                    <svg viewBox="0 0 1000 400" preserveAspectRatio="none" aria-hidden="true">
                        <defs><linearGradient id="nt" x1="0" y1="0" x2="1" y2="0"><stop offset=".45" stop-color="#8c0b2d" stop-opacity=".72"/><stop offset="1" stop-color="#d08a35" stop-opacity=".8"/></linearGradient><linearGradient id="nf" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#fff"/><stop offset="1" stop-color="#fff" stop-opacity=".18"/></linearGradient><mask id="nm"><rect width="1000" height="400" fill="url(#nf)"/></mask></defs>
                        <path class="fill" mask="url(#nm)" d="{{ $curve('total') }} L1000 400 L0 400Z" fill="url(#nt)"/>
                        <path class="edge" pathLength="1" d="{{ $curve('total') }}" stroke="#8c0b2d"/>
                        <path class="edge" pathLength="1" d="{{ $curve('new') }}" stroke="#d99a34"/>
                    </svg>
                    @foreach ($growth as $i => $m)<span class="x {{ $loop->first ? 'first' : ($loop->last ? 'last' : '') }}" style="left:{{ $i * $wide / 10 }}%">{{ $m['label'] }}</span>@endforeach
                    <span class="spot"></span><div class="tip" aria-live="polite"></div>
                </div>
            </section>

            {{-- ── Emails ── --}}
            <section class="ash-card nw-list" id="campaigns" aria-labelledby="c-t">
                <header><div><h2 id="c-t">Campaigns</h2><p>Recent newsletter performance</p></div>
                    @if ($total > 5)<a class="go" href="{{ $here(['all' => request('all') ? null : 1], '#campaigns') }}">{{ request('all') ? 'Show less' : 'View All' }} <x-ai n="arrow"/></a>@endif</header>
                @if ($campaigns->isEmpty())
                    <div class="wk-empty"><x-ai n="mail"/><p>No email yet. Write the first one in the form. A draft is saved here until you send it.</p></div>
                @else
                    <div class="nw-table"><table>
                        <thead><tr><th>Campaign</th><th>Status</th><th>Sent</th><th>Opens</th><th>Clicks</th><th>Performance</th><th><span class="sr-only">Actions</span></th></tr></thead>
                        <tbody>
                        @foreach ($campaigns as $row)
                            @php $done = in_array($row->status, ['sent', 'sending', 'stopped'], true) && $row->sent_count; @endphp
                            <tr class="{{ $edit->is($row) ? 'on' : '' }}">
                                <td data-l="Campaign"><div class="nw-name">@if ($row->post)<img src="{{ $row->post->picture }}" alt="" loading="lazy">@else<span class="no"><x-ai n="mail"/></span>@endif<p><b>{{ $row->subject }}</b><small>@if ($row->status === 'scheduled'){{ $local($row->send_at)->format('M j, Y • g:i A') }}@elseif ($row->sent_at){{ $local($row->sent_at)->format('M j, Y') }}@else Edited {{ $row->updated_at->diffForHumans() }}@endif{{ $row->kind === 'article' ? ' • Article alert' : '' }}</small></p></div></td>
                                <td data-l="Status"><i class="nw-state {{ $row->status }}">{{ $states[$row->status] }}</i></td>
                                <td data-l="Sent">{{ $done ? number_format($row->sent_count) : '–' }}@if ($row->fail_count)<small class="bad" title="These addresses did not take the email">{{ $row->fail_count }} failed</small>@endif</td>
                                <td data-l="Opens">{{ $done ? $row->share('open').'%' : '–' }}</td>
                                <td data-l="Clicks">{{ $done ? $row->share('click').'%' : '–' }}</td>
                                <td data-l="Performance"><span class="nw-perf {{ $done ? '' : 'none' }}" role="img" aria-label="{{ $done ? $row->open_count.' opened, '.$row->click_count.' clicked' : 'No numbers yet' }}"><i style="--h:{{ $done ? 100 : 60 }}%" title="Sent"></i><i style="--h:{{ $done ? max(4, $row->share('open')) : 40 }}%" title="Opened"></i><i style="--h:{{ $done ? max(4, $row->share('click')) : 25 }}%" title="Clicked"></i></span></td>
                                <td><details class="ash-pop nw-menu"><summary aria-label="Actions for {{ $row->subject }}">•••</summary><div class="ash-drop">
                                    @if ($row->open)<a href="{{ $here(['edit' => $row->id], '#form') }}">Edit</a>@endif
                                    <a href="{{ route('admin.campaigns.preview', $row) }}" target="_blank" rel="noopener">Look at it</a>
                                    <form method="POST" action="{{ route('admin.campaigns.copy', $row) }}">@csrf<button>Make a copy</button></form>
                                    @if (in_array($row->status, ['scheduled', 'sending'], true))<form method="POST" action="{{ route('admin.campaigns.stop', $row) }}">@csrf<button>Stop</button></form>@endif
                                    @if ($row->status !== 'sending')<form method="POST" action="{{ route('admin.campaigns.destroy', $row) }}" data-confirm="Delete <b>{{ $row->subject }}</b> with its numbers? This cannot be undone.">@csrf @method('DELETE')<button>Delete</button></form>@endif
                                </div></details></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                @endif
            </section>

            {{-- ── People ── --}}
            <section class="ash-card nw-list" id="people" aria-labelledby="p-t">
                <header><div><h2 id="p-t">Subscribers</h2><p>Manage your newsletter audience</p></div>@if ($active)<a class="btn btn-ghost" href="{{ route('admin.subscribers.export') }}"><x-ai n="load"/> Export</a>@endif</header>
                <form class="nw-find" method="GET" action="{{ route('admin.subscribers.index') }}#people" data-auto>
                    <label><x-ai n="search"/><input class="input" type="search" name="find" value="{{ request('find') }}" placeholder="Search email or name..." aria-label="Search email or name"></label>
                    <select class="input" name="state" aria-label="Status"><option value="">All Status</option><option value="active" @selected(request('state') === 'active')>Active</option><option value="left" @selected(request('state') === 'left')>Unsubscribed</option></select>
                    <select class="input" name="source" aria-label="Source"><option value="">All Sources</option>@foreach ($places as $key => $name)<option value="{{ $key }}" @selected(request('source') === $key)>{{ $name }}</option>@endforeach</select>
                    <noscript><button class="btn btn-ghost">Show</button></noscript>
                </form>
                @if ($subscribers->isEmpty())
                    <div class="wk-empty"><x-ai n="people"/><p>{{ $all ? 'Nobody fits this search.' : 'Nobody has joined yet. The form is on your Blog page and in every article.' }}</p>@if ($all)<a class="btn btn-ghost" href="{{ route('admin.subscribers.index') }}#people">Show all</a>@endif</div>
                @else
                    <div class="nw-table people"><table>
                        <thead><tr><th>Subscriber</th><th>Email</th><th>Source</th><th>Date Joined</th><th>Status</th><th><span class="sr-only">Delete</span></th></tr></thead>
                        <tbody>
                        @foreach ($subscribers as $row)
                            <tr>
                                <td data-l="Subscriber"><div class="nw-name"><span class="face" aria-hidden="true">{{ mb_strtoupper(mb_substr($row->name ?: $row->email, 0, 1)) }}</span><p>{{ $row->name ?: 'No name given' }}</p></div></td>
                                <td data-l="Email" class="mail">{{ $row->email }}</td>
                                <td data-l="Source">{{ $places[$row->source ?? 'unknown'] ?? $row->source }}</td>
                                <td data-l="Joined">{{ $local($row->created_at)->format('M j, Y') }}</td>
                                <td data-l="Status"><i class="nw-on {{ $row->left_at ? 'left' : '' }}">{{ $row->left_at ? 'Unsubscribed' : 'Active' }}</i></td>
                                <td><form method="POST" action="{{ route('admin.subscribers.destroy', $row) }}" data-confirm="Delete <b>{{ $row->email }}</b>? This cannot be undone.">@csrf @method('DELETE')<button class="nw-del" aria-label="Delete {{ $row->email }}" title="Delete"><x-ai n="trash"/></button></form></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                    {{ $subscribers->links('admin.partials.pages') }}
                @endif
            </section>
        </div>

        <div class="nw-col">
            {{-- ── Write ── --}}
            <section class="ash-card wk-form nw-form" id="form" aria-labelledby="f-t">
                <header>
                    <div class="with-ico"><x-ai n="star"/><div><h2 id="f-t">{{ $isAuto ? $autoName : ($edit->exists ? 'Edit Campaign' : 'Create Campaign') }}</h2><p>{{ $isAuto ? 'The text of this automatic email' : 'Compose your next email' }}</p></div></div>
                    @if ($edit->exists)<a class="wk-tag big" href="{{ route('admin.subscribers.index') }}#form" title="Close and start a new one">New one <x-ai n="close"/></a>@endif
                </header>
                <form method="POST" action="{{ $edit->exists ? route('admin.campaigns.update', $edit) : route('admin.campaigns.store') }}" data-guard id="write" data-people="{{ $active }}">
                    @csrf
                    @if ($edit->exists) @method('PUT') @endif
                    <input type="hidden" name="go" value="draft">
                    @if ($errors->any())<p class="wk-alert" role="alert">Not saved yet. Please check the marked {{ Str::plural('field', $errors->count()) }}.</p>@endif
                    <div class="wk-fields">
                        <x-field name="subject" label="Subject" :value="$edit->subject" best="80" max="150" wide required placeholder="Laravel tips and lessons for this week"/>
                        <x-field name="preview" label="Preview Text" :value="$edit->preview" best="120" max="200" wide placeholder="The grey line next to the subject in the inbox"/>
                        @if (! $isAuto || $edit->kind === 'back')
                            <div class="wf wide">
                                <label for="f-post_id">Choose Article</label>
                                <div class="nw-pick"><span><img id="nw-pic" src="{{ $posts->firstWhere('id', $picked)?->picture }}" alt="" @if (! $posts->firstWhere('id', $picked)) hidden @endif><x-ai n="doco"/></span>
                                    <select id="f-post_id" class="input" name="post_id"><option value="" data-pic="">{{ $isAuto ? 'Always the latest article' : 'No article' }}</option>@foreach ($posts as $post)<option value="{{ $post->id }}" data-pic="{{ $post->picture }}" @selected((int) $picked === $post->id)>{{ $post->title }}</option>@endforeach</select></div>
                                @error('post_id')<small class="field-error">{{ $message }}</small>@enderror
                            </div>
                        @endif
                        <div class="wf wide nw-body">
                            <label>Email Content <i>*</i></label>
                            <textarea id="body" name="body" rows="9" required aria-label="Email content" data-upload="{{ route('admin.posts.picture') }}">{{ old('body', $edit->body) }}</textarea>
                            @error('body')<small class="field-error">{{ $message }}</small>@enderror
                            <div class="nw-add"><button type="button" class="btn btn-ghost" data-put="[article]"><x-ai n="doco"/> Insert Article Card</button><button type="button" class="btn btn-ghost" data-put="{first_name}" title="Becomes the name of the reader, or “there”">+ Name</button></div>
                        </div>
                    </div>
                    <div class="nw-row">
                        <button class="btn btn-ghost" data-go="test"><x-ai n="mailo"/> Send Test Email</button>
                        @if ($isAuto)
                            <button class="btn btn-primary" data-go="draft"><x-ai n="tick"/> Save Text</button>
                        @else
                            <button class="btn btn-ghost" data-go="draft"><x-ai n="save"/> Save Draft</button>
                        @endif
                    </div>
                    @unless ($isAuto)
                        <div class="nw-plan"><label for="f-send_at"><x-ai n="date"/> Schedule</label><input id="f-send_at" class="input" type="datetime-local" name="send_at" value="{{ old('send_at', $local($edit->send_at)?->format('Y-m-d\TH:i')) }}"><button class="btn btn-gold" data-go="plan">Plan it</button></div>
                        @error('send_at')<small class="field-error">{{ $message }}</small>@enderror
                        <button class="btn btn-primary nw-send" data-go="send" @disabled(! $ready || ! $active)><x-ai n="send"/> Send to All Subscribers</button>
                        <p class="nw-foot">{{ number_format($active) }} {{ Str::plural('subscriber', $active) }} • Personalized with {first_name}</p>
                    @endunless
                    @if ($edit->exists)<a class="go nw-look" href="{{ route('admin.campaigns.preview', $edit) }}" target="_blank" rel="noopener">Look at the saved email <x-ai n="out"/></a>@endif
                </form>
            </section>

            {{-- ── Sources ── --}}
            <section class="ash-card" aria-labelledby="s-t">
                <header><div><h2 id="s-t">Signup Sources</h2><p>Where subscribers join from</p></div></header>
                <div class="ash-donut">
                    <div class="wheel"><x-ring :parts="$sources->values()->map(fn ($n, $i) => [$n / max(1, $active) * 100, $colours[$i % 5]])->all()"/><div><b>{{ number_format($active) }}</b><span>{{ Str::plural('Subscriber', $active) }}</span></div></div>
                    <ul>@forelse ($sources as $key => $n)<li style="--c:{{ $colours[$loop->index % 5] }}"><span>{{ $places[$key] ?? $key }}</span><b>{{ round($n / $active * 100) }}%</b></li>@empty<li class="none">The pages with your form show here with the first sign-up.</li>@endforelse</ul>
                </div>
            </section>
        </div>
    </div>

    {{-- ── Automations ── --}}
    <section class="ash-card nw-auto" id="auto" aria-labelledby="a-t">
        <header><div class="with-ico"><x-ai n="star"/><div><h2 id="a-t">Automations</h2><p>Automatic emails. They are off until you switch them on.</p></div></div></header>
        <ul>
            @foreach (config('newsletter.automations') as $kind => [$name, $text, $time, $icon])
                <li><span class="tile"><x-ai :n="$icon"/></span><p><b>{{ $name }}</b><small>{{ $text }}</small></p><span class="when">1 email • {{ $time }}</span>
                    <button type="button" class="toggle {{ isset($auto[$kind]) ? 'on' : '' }}" data-toggle-url="{{ route('admin.subscribers.automation', $kind) }}" role="switch" aria-checked="{{ isset($auto[$kind]) ? 'true' : 'false' }}" aria-label="{{ $name }}"></button>
                    <a href="{{ route('admin.subscribers.index', ['auto' => $kind]) }}#form" aria-label="Edit the text of {{ $name }}" title="Edit the text"><x-ai n="pen"/></a></li>
            @endforeach
        </ul>
    </section>
    <p class="wk-note"><x-ai n="info"/> <span>Every email has an unsubscribe link. Some mail programs hide or add opens, so read the open rate as a rough number.</span></p>
</div>
@endsection

@push('scripts')
    <template id="editor-icons">@foreach (['chain', 'quote', 'list', 'nums', 'code', 'pic', 'big'] as $n)<span data-n="{{ $n }}"><x-ai :n="$n"/></span>@endforeach</template>
    @js('js/admin-work.js')
    @js('js/editor.js')
    @js('js/admin-news.js')
@endpush
