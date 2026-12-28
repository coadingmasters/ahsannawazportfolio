{{-- One drawn example screen for the 3D carousel. $key says which one.
     All names and lines are neutral samples, not real clients or numbers. --}}
@php
    $side = fn (array $items, int $on = 0) => '<aside><img src="'.asset('images/brand/ai-mark-96.webp').'" alt="" width="96" height="96" loading="lazy" decoding="async">'.collect($items)->map(fn ($l, $i) => '<span'.($i === $on ? ' class="on"' : '').'><i></i>'.$l.'</span>')->implode('').'</aside>';
@endphp
@switch($key)
    @case('checkout')
        <div class="ui-main buy"><div class="card-ui"><b class="big-b">Checkout</b><div class="ui-title"><small>Pro Plan — Monthly</small><em class="flip"></em></div><hr>@foreach (['Workspace', 'Team seats', 'Dashboards', 'Email sending'] as $i => $l)<p class="sum" style="--k:{{ $i }}"><small>{{ $l }}</small><u style="width:{{ 4.6 - $i * .5 }}em"></u></p>@endforeach<p class="sum tot"><b>Total</b><u></u></p></div>
            <div class="pays"><div class="card-ui pay-s"><span class="s-logo"><svg viewBox="0 0 24 24"><use href="{{ asset('images/skills/icons.svg') }}#stripe"/></svg></span><span><b>Stripe</b><small>Card •••• ••••</small></span></div><div class="pay-p"><svg viewBox="0 0 24 24"><use href="{{ asset('images/skills/icons.svg') }}#paypal"/></svg>PayPal</div><div class="pay-n"><span>Pay now →</span><span>Paid ✓</span></div><small>Example checkout</small></div></div>
        @break
    @case('backend')
        {!! $side(['Routes', 'Models', 'Jobs', 'Events', 'Tests'], 0) !!}
        <div class="ui-main"><div class="ui-title"><b>Backend</b><small>All checks passed <em class="ping"></em></small></div>
            <div class="term">@foreach (['Route::post(\'/leads\', function (LeadRequest $request) {', '    $lead = Lead::create($request->validated());', '', '    FollowUp::dispatch($lead)->delay(now()->addDay());', '', '    return LeadResource::make($lead);', '});'] as $i => $l)<p style="--k:{{ $i }}">{{ $l ?: ' ' }}</p>@endforeach<i class="caret"></i></div>
            <div class="duo">@foreach (['Lead is saved', 'Follow-up is queued', 'Guests are blocked', 'Answer is valid'] as $i => $l)<div class="card-ui line-r" style="--k:{{ $i + 3 }}"><i class="ok-t">✓</i><span><b>{{ $l }}</b></span></div>@endforeach</div></div>
        @break
    @case('crm')
        {!! $side(['Dashboard', 'Leads', 'Pipeline', 'Campaigns', 'Settings'], 2) !!}
        <div class="ui-main"><div class="ui-find"><span>Search leads…</span><q>+ Add Lead</q></div>
            <div class="ui-title"><b>Sales Pipeline</b><small>This month <em class="up"></em></small></div>
            <div class="kan">@foreach (['New Lead', 'Contacted', 'Proposal', 'Closed Won'] as $i => $c)<div><b>{{ $c }}</b><p class="lead-c m{{ $i }}"><i class="av a{{ $i }}"></i><span><small>Sample lead</small><u class="w6"></u></span></p><u class="prog" style="--w:{{ 34 + $i * 20 }}%;--k:{{ $i }}"></u></div>@endforeach</div>
            <div class="duo d64"><div class="card-ui"><b>Activity</b><svg class="wave" viewBox="0 0 200 60" preserveAspectRatio="none"><path class="area" d="M0 50 20 42 38 46 56 32 74 40 92 26 110 34 128 18 146 28 164 14 182 22 200 5V60H0Z"/><path class="line" pathLength="100" d="M0 50 20 42 38 46 56 32 74 40 92 26 110 34 128 18 146 28 164 14 182 22 200 5"/></svg></div>
                <div class="card-ui"><b>Replies</b>@foreach (['Interested', 'Later', 'Question', 'Not now'] as $i => $l)<span class="row"><i class="dot"></i><small>{{ $l }}</small><u class="prog" style="--w:{{ 78 - $i * 16 }}%;--k:{{ $i }}"></u></span>@endforeach</div></div></div>
        @break
    @case('email')
        {!! $side(['Dashboard', 'Campaigns', 'Lists', 'Templates', 'Reports'], 1) !!}
        <div class="ui-main"><div class="ui-find"><span>Search campaigns…</span><q>+ New Campaign</q></div>
            <div class="ui-title"><b>Email Campaigns</b><small>Sending <em class="ping"></em></small></div>
            <div class="rows">@foreach (['Welcome sequence', 'Follow-up, step 2', 'Product update', 'Old leads'] as $i => $l)<div class="card-ui line-r" style="--k:{{ $i }}"><i class="av a{{ $i }}"></i><span><b>{{ $l }}</b><small>Example campaign</small></span><u class="prog" style="--w:{{ 88 - $i * 19 }}%;--k:{{ $i }}"></u></div>@endforeach</div>
            <div class="card-ui grow"><b>Reply Tracking</b><svg class="wave" viewBox="0 0 200 50" preserveAspectRatio="none"><path class="area" d="M0 42 22 30 44 38 66 20 88 32 112 12 134 26 156 8 178 18 200 4V50H0Z"/><path class="line" pathLength="100" d="M0 42 22 30 44 38 66 20 88 32 112 12 134 26 156 8 178 18 200 4"/></svg></div></div>
        @break
    @case('inbox')
        {!! $side(['Inbox', 'Interested', 'Follow up', 'Sent', 'Archive']) !!}
        <div class="ui-main split"><div class="mails">@foreach (['Sounds good', 'Can we talk?', 'Pricing question', 'Next month', 'Thank you'] as $i => $l)<div class="card-ui mail {{ $i ? '' : 'new' }}" style="--k:{{ $i }}"><i class="av a{{ $i % 4 }}"></i><span><b>{{ $l }}</b><u class="w8"></u></span></div>@endforeach</div>
            <div class="card-ui talk"><div class="ui-title"><b>Sounds good</b><q class="ghost">Interested</q></div><p class="say in-s" style="--k:0">Thanks for your message. Can you show me how it works?</p><p class="say out-s" style="--k:1">Of course. Here are two times for a short call.</p><p class="say in-s" style="--k:2">The first one is perfect.</p><div class="write"><span>Write a reply…</span><q>Send</q></div></div></div>
        @break
    @case('api')
        {!! $side(['Overview', 'Endpoints', 'Tokens', 'Webhooks', 'Logs'], 1) !!}
        <div class="ui-main"><div class="ui-find"><span><b class="verb">GET</b>/api/v1/leads</span><q>Send</q></div>
            <div class="duo d46"><div class="ends">@foreach ([['GET', 'leads'], ['POST', 'leads'], ['PUT', 'leads/{id}'], ['GET', 'campaigns'], ['POST', 'webhooks'], ['DEL', 'tokens/{id}']] as $i => [$v, $l])<div class="card-ui" style="--k:{{ $i }}"><b class="verb v{{ $v }}">{{ $v }}</b><small>/{{ $l }}</small></div>@endforeach</div>
                <div class="term"><p><b>200 OK</b></p>@foreach (['{', '  "data": [{', '    "id": 1,', '    "name": "Sample lead",', '    "stage": "contacted",', '    "source": "website"', '  }],', '  "next_page": null', '}'] as $i => $l)<p style="--k:{{ $i }}">{{ $l }}</p>@endforeach<i class="caret"></i></div></div></div>
        @break
    @case('reports')
        {!! $side(['Overview', 'Reports', 'Users', 'Data', 'Settings'], 1) !!}
        <div class="ui-main"><div class="ui-find"><span>Search reports…</span><q class="ghost">Last 6 months</q></div>
            <div class="ui-title"><b>Reports</b><small>Example data</small></div>
            <div class="duo d64"><div class="card-ui"><b>Leads per month</b><div class="bars">@foreach ([[38, 22], [52, 34], [46, 40], [70, 48], [62, 56], [92, 70]] as $i => [$a, $b])<span style="--k:{{ $i }}"><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</div></div>
                <div class="card-ui"><b>Lead sources</b><div class="pie"><svg viewBox="0 0 42 42">@foreach ([['#7a1433', 34, 0], ['#d9a75f', 28, 34], ['#c58a43', 22, 62], ['#efb6a2', 16, 84]] as [$c, $v, $o])<circle r="15.9" cx="21" cy="21" pathLength="100" stroke="{{ $c }}" stroke-dasharray="{{ $v - .8 }} 100" stroke-dashoffset="-{{ $o }}"/>@endforeach</svg></div></div></div>
            <div class="card-ui grow"><b>Growth</b><svg class="wave" viewBox="0 0 200 50" preserveAspectRatio="none"><path class="area" d="M0 46 24 40 48 42 72 32 96 34 120 22 144 26 168 12 200 4V50H0Z"/><path class="line" pathLength="100" d="M0 46 24 40 48 42 72 32 96 34 120 22 144 26 168 12 200 4"/></svg></div></div>
        @break
    @case('security')
        {!! $side(['Overview', 'Security', 'Roles', 'Sessions', 'Audit log'], 1) !!}
        <div class="ui-main"><div class="ui-title big-t"><b>Login and Security</b><q class="ghost">Protected</q></div>
            <div class="duo d46"><div class="card-ui shield"><img src="{{ asset('images/services/lock.webp') }}" alt="" width="320" height="320" loading="lazy" decoding="async"><b>Two-Step Login</b><span class="pin">@for ($i = 0; $i < 6; $i++)<i style="--k:{{ $i }}"></i>@endfor</span></div>
                <div class="rows">@foreach (['Two-step login', 'Role-based access', 'Close old sessions', 'Limit login attempts', 'Keep an audit log'] as $i => $l)<div class="card-ui line-r" style="--k:{{ $i }}"><span><b>{{ $l }}</b></span><em class="flip"></em></div>@endforeach</div></div>
            <div class="card-ui"><b>Roles</b>@foreach (['Owner', 'Manager', 'Team member'] as $i => $l)<span class="row"><i class="dot"></i><small>{{ $l }}</small><u class="prog" style="--w:{{ 100 - $i * 32 }}%;--k:{{ $i }}"></u></span>@endforeach</div></div>
        @break
    @case('saas')
        {!! $side(['Dashboard', 'Team', 'Projects', 'Billing', 'Settings'], 1) !!}
        <div class="ui-main"><div class="ui-find"><span>Search…</span><q>+ Invite</q></div>
            <div class="ui-title"><b>Team Workspace</b><small>Workspace A <em class="ping"></em></small></div>
            <div class="duo">@foreach (['Owner', 'Manager', 'Developer', 'Support'] as $i => $l)<div class="card-ui line-r" style="--k:{{ $i }}"><i class="av a{{ $i }}"></i><span><b>{{ $l }}</b><u class="w8"></u></span></div>@endforeach</div>
            <div class="card-ui grow"><div class="ui-title"><b>Pro Plan</b><q class="ghost">Active</q></div>@foreach (['Team members', 'Projects', 'Storage'] as $i => $l)<span class="row tall"><small>{{ $l }}</small><u class="prog" style="--w:{{ 72 - $i * 18 }}%;--k:{{ $i }}"></u></span>@endforeach</div></div>
        @break
@endswitch
