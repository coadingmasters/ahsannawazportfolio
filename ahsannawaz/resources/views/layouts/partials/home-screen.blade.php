{{-- The screen of $project on the home page: its cover, or a drawn screen with neutral labels. --}}
@php
    $art = fn (string $name) => asset("images/home/{$name}.webp");
    // Bar heights. Decoration only, so no figures are shown.
    $barsWide = [[30, 18], [82, 34], [48, 36], [66, 36], [54, 32], [84, 36], [80, 50], [68, 40], [100, 58]];
@endphp
@if ($project->image_url)
    <img class="cover" src="{{ $project->image_url }}" alt="{{ $project->picture_text }}" width="1200" height="620" loading="lazy" decoding="async">
@elseif ($project->key_name === 'harboify')
    <span class="ui ui-harb">
                    <aside><strong><img src="{{ $art('harboify') }}" alt="" loading="lazy" decoding="async" width="320" height="320">Harboify</strong>@foreach (['Home', 'Leads', 'Sequences', 'Pipeline', 'Mailboxes', 'Inbox', 'Campaigns', 'Verification', 'Settings'] as $i => $l)<span @class(['on' => $i === 1])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>Leads</small><em></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="ui-title"><b>CRM &amp; Email Outreach</b><q>+ New lead</q></span>
                        <span class="trio"><span class="card-ui"><b>Recent leads</b>@for ($i = 0; $i < 4; $i++)<span class="row"><i class="av a{{ $i }}"></i><u></u></span>@endfor</span><span class="card-ui"><b>Sequences</b>@foreach (['Intro', 'Follow-up', 'Reminder', 'Closing'] as $i => $l)<span class="row"><small>{{ $l }}</small><u class="prog" style="--w:{{ 80 - $i * 15 }}%"></u></span>@endforeach</span><span class="card-ui"><b>Replies</b><span class="bars">@foreach ([[24, 40], [52, 32], [62, 36], [98, 72]] as [$a, $b])<span><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</span></span></span>
                        <span class="tbl">@for ($i = 0; $i < 6; $i++)<span><i></i><small>{{ $i ? 'Contact' : 'Name' }}</small><small>{{ $i ? 'Company' : 'Company' }}</small><small>{{ $i ? 'Email step' : 'Step' }}</small><small>{{ $i ? 'Open' : 'State' }}</small>@if ($i)<q>Active</q>@else<small>Status</small>@endif</span>@endfor</span>
                    </span></span>
@elseif ($project->key_name === 'pargoads')
    <span class="ui ui-light">
                    <aside><strong><img src="{{ $art('pargoads') }}" alt="" loading="lazy" decoding="async" width="320" height="320">PargoAds</strong>@foreach (['Dashboard', 'Campaigns', 'Contacts', 'Lists', 'Templates', 'Queues', 'Servers', 'Reports', 'Settings'] as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>Campaign Platform</small><em class="gold"></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="ui-title ttl"><b>PargoAds<small>Campaign Platform</small></b><q class="ghost">+ New</q></span>
                        <span class="wide"><span class="card-ui"><span class="bars">@foreach ($barsWide as [$a, $b])<span><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</span></span><span class="card-ui"><b>Delivery</b>@foreach (['Sent', 'Opened', 'Clicked', 'Bounced'] as $l)<span class="row"><i class="dot"></i><small>{{ $l }}</small></span>@endforeach</span></span>
                        <span class="tbl">@for ($i = 0; $i < 4; $i++)<span><i></i><small>{{ $i ? 'Campaign' : 'Name' }}</small><small>{{ $i ? 'Contact list' : 'List' }}</small><small>{{ $i ? 'Template' : 'Template' }}</small><small>{{ $i ? 'Queue' : 'Queue' }}</small>@if ($i)<q>Sending</q>@else<small>Status</small>@endif</span>@endfor</span>
                    </span></span>
@elseif ($project->key_name === 'lootism')
    <span class="ui ui-light">
                    <aside><strong><img src="{{ $art('lootism') }}" alt="" loading="lazy" decoding="async" width="320" height="320">Lootism</strong>@foreach (['Deals', 'Stores', 'Coupons', 'Categories', 'Products', 'Imports', 'Reviews', 'Settings'] as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>Deals Platform</small><em class="gold"></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="ui-title ttl"><b>Lootism<small>Deals and coupons</small></b><q class="ghost">+ Deal</q></span>
                        <span class="deals">@foreach ([1, 2, 3, 4, 2, 1, 4, 3] as $d)<span><img src="{{ $art("deal-{$d}") }}" alt="" loading="lazy" decoding="async" width="222" height="186"><q>Deal</q><b>Store deal</b><small>View coupon</small></span>@endforeach</span>
                    </span></span>
@elseif ($project->key_name === 'purrquery')
    <span class="ui ui-light">
                    <aside><strong><img src="{{ $art('purrquery') }}" alt="" loading="lazy" decoding="async" width="320" height="320">PurrQuery</strong>@foreach (['Home', 'Guides', 'Cat Names', 'Breeds', 'Health', 'Tools', 'Articles', 'About'] as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>Home</small><em class="gold"></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="purr"><span class="hero-cat"><b>PurrQuery</b><u></u><u class="w6"></u><q>Read guides</q><img src="{{ $art('cat') }}" alt="" loading="lazy" decoding="async" width="321" height="222"></span><span class="card-ui"><b>Cat names</b><u></u><u></u><u class="w6"></u><q>Generate</q></span>
                        @foreach (['Guides', 'Free tools', 'Breeds & care'] as $l)<span class="card-ui"><img src="{{ $art('purrquery') }}" alt="" loading="lazy" decoding="async" width="320" height="320"><b>{{ $l }}</b><u></u><u></u><u class="w6"></u><q>Open</q></span>@endforeach</span>
                    </span></span>
@else
    <span class="ui ui-light">
                    <aside><strong><x-pro-art :project="$project"/>{{ $project->title }}</strong>@foreach (array_slice(['Dashboard', ...array_slice($project->features ?? [], 0, 5), 'Reports', 'Users', 'Settings'], 0, 9) as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>{{ $project->type['name'] }}</small><em class="gold"></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="ui-title ttl"><b>{{ $project->title }}<small>{{ $project->line }}</small></b><q class="ghost">+ New</q></span>
                        <span class="wide"><span class="card-ui"><span class="bars">@foreach ($barsWide as [$a, $b])<span><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</span></span><span class="card-ui"><b>Overview</b>@foreach (['New', 'Open', 'Active', 'Done'] as $l)<span class="row"><i class="dot"></i><small>{{ $l }}</small></span>@endforeach</span></span>
                        <span class="tbl">@for ($i = 0; $i < 4; $i++)<span><i></i><small>{{ $i ? 'Entry' : 'Name' }}</small><small>{{ $i ? 'Group' : 'Group' }}</small><small>{{ $i ? 'Step' : 'Step' }}</small><small>{{ $i ? 'Date' : 'Date' }}</small>@if ($i)<q>Active</q>@else<small>Status</small>@endif</span>@endfor</span>
                    </span></span>
@endif
