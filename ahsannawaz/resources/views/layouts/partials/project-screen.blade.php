{{-- The screen of $project: its cover image, or a drawn example with neutral samples.
     No numbers are shown, because these are not real results. $draw forces the drawing. --}}
@php
    $kind = $project->type['screen'];
    $menu = [
        'crm' => ['Dashboard', 'Leads', 'Campaigns', 'Sequences', 'Pipeline', 'Reports', 'Settings'],
        'email' => ['Campaigns', 'Sending', 'Lists', 'Templates', 'Bounces', 'Reports'],
        'data' => ['Deals', 'Stores', 'Categories', 'Coupons', 'Products', 'Imports'],
        'homes' => ['Search', 'Listings', 'Saved', 'Agents', 'Map'],
        'content' => ['Tools', 'Guides', 'Names', 'Topics'],
        'plain' => ['Overview', 'Records', 'Users', 'Reports', 'Settings'],
    ][$kind];
    $deal = fn (int $n) => asset("images/home/deal-{$n}.webp");
    $home = fn (int $n) => asset("images/projects/home-{$n}.webp");
    $lazy = 'loading="lazy" decoding="async"';
    $chart = '<div class="bars">'.collect([[34, 20], [32, 46], [54, 34], [44, 78], [70, 50], [88, 80]])->map(fn ($h, $i) => "<span style=\"--k:{$i}\"><i style=\"--h:{$h[0]}%\"></i><i style=\"--h:{$h[1]}%\"></i></span>")->implode('').'</div>';
    $donut = '<div class="pie"><svg viewBox="0 0 42 42">'.collect([['#d9a75f', 40, 0], ['#7a1433', 34, 40], ['#c58a43', 14, 74], ['#d8bfae', 12, 88]])->map(fn ($p) => '<circle r="15.9" cx="21" cy="21" pathLength="100" stroke="'.$p[0].'" stroke-dasharray="'.($p[1] - .8).' 100" stroke-dashoffset="-'.$p[2].'"/>')->implode('').'</svg></div>';
@endphp
<div @class(['psc', "k-{$kind}", 'has-shot' => $project->has_real_image && empty($draw)])>
@if ($project->has_real_image && empty($draw))
    <img class="pshot" src="{{ $project->image_url }}" alt="{{ $project->picture_text }}" {!! App\Support\Pic::size($project->image_url) !!} loading="lazy" decoding="async">
@else
    <div class="ui" aria-hidden="true">
        <aside><strong>@include('layouts.partials.project-logo')<span>{{ $project->title }}</span></strong>@foreach ($menu as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
        <div class="ui-main">
            <div class="p-top"><b>{{ ['crm' => 'Pipeline Overview', 'email' => 'Campaigns', 'data' => 'Top Deals', 'homes' => 'Homes for you', 'content' => 'Cat Name Generator', 'plain' => 'Overview'][$kind] }}</b><span class="p-find">Search…</span><i class="p-bell"></i><i class="av"></i></div>
            @switch($kind)
                @case('data')
                    <div class="p-deals"><div class="card-ui p-ch"><b>New deals</b>{!! $chart !!}<u class="w8"></u></div>
                        @foreach (['Shoes', 'Sneakers', 'Headphones', 'Audio'] as $i => $l)<div class="card-ui p-deal" style="--k:{{ $i }}"><span class="cut">DEAL</span><img src="{{ $deal($i + 1) }}" alt="" {!! App\Support\Pic::size($deal($i + 1)) !!} {!! $lazy !!}><b>{{ $l }}</b><q>Shop Now</q></div>@endforeach</div>
                    @break
                @case('homes')
                    <div class="p-bar"><span>City, area or project…</span><q>Search</q></div>
                    <div class="p-homes">@foreach (['Family house', 'Garden villa', 'Modern home'] as $i => $l)<div class="card-ui p-home" style="--k:{{ $i }}"><img src="{{ $home([2, 3, 1][$i]) }}" alt="" {!! App\Support\Pic::size($home([2, 3, 1][$i])) !!} {!! $lazy !!}><b>{{ $l }}</b><small>Sample listing</small></div>@endforeach</div>
                    <div class="card-ui p-more">@foreach (['Location', 'Price range', 'Bedrooms'] as $i => $l)<span class="row"><small>{{ $l }}</small><u class="prog" style="--w:{{ 78 - $i * 20 }}%;--k:{{ $i }}"></u></span>@endforeach</div>
                    @break
                @case('content')
                    <div class="p-gen"><img src="{{ asset('images/home/cat.webp') }}" alt="" {!! App\Support\Pic::size(asset('images/home/cat.webp')) !!} {!! $lazy !!}><div><b>Find a name for your cat</b><span class="p-in">Playful, soft, short…</span><q>Generate Name</q></div></div>
                    <div class="p-names">@foreach (['Luna', 'Milo', 'Simba', 'Coco'] as $i => $l)<span class="card-ui" style="--k:{{ $i }}"><b>{{ $l }}</b><u class="w6"></u></span>@endforeach</div>
                    <div class="duo">@foreach (['Cat guides', 'Data tools'] as $l)<div class="card-ui"><b>{{ $l }}</b><u></u><u class="w8"></u><u class="w6"></u></div>@endforeach</div>
                    @break
                @default
                    <div class="p-stats">@foreach ($kind === 'crm' ? ['Total Leads', 'Active Campaigns', 'Replies', 'Bounce Rate'] : ($kind === 'email' ? ['Sending', 'Delivered', 'Replies', 'Bounces'] : ['Records', 'Users', 'Requests', 'Tasks']) as $i => $l)<div class="card-ui"><small>{{ $l }}</small><u class="prog" style="--w:{{ [82, 56, 68, 16][$i] }}%;--k:{{ $i }}"></u></div>@endforeach</div>
                    <div class="p-two"><div class="card-ui">{!! $chart !!}</div>
                        <div class="card-ui"><svg class="wave" viewBox="0 0 200 60" preserveAspectRatio="none"><path class="area" d="M0 44 22 30 40 38 62 34 84 16 104 28 124 24 146 12 164 20 184 12 200 4V60H0Z"/><path class="line" pathLength="100" d="M0 44 22 30 40 38 62 34 84 16 104 28 124 24 146 12 164 20 184 12 200 4"/><path class="line l2" pathLength="100" d="M0 50 24 42 44 46 66 32 88 24 108 34 130 28 150 32 172 24 200 26"/></svg></div></div>
                    <div class="p-tab"><div class="card-ui"><p><b>{{ $kind === 'email' ? 'Campaign' : 'New' }}</b><b>{{ $kind === 'email' ? 'Status' : 'Contacted' }}</b><b>{{ $kind === 'email' ? 'Sent' : 'Replied' }}</b></p>
                        @foreach ($kind === 'email' ? ['Welcome', 'Follow-up', 'Update'] : ['Sample lead', 'Sample lead', 'Sample lead'] as $i => $l)<p style="--k:{{ $i }}"><small><i class="dot pd{{ $i }}"></i>{{ $kind === 'plain' ? 'Sample row' : $l }}</small><u class="w8"></u><u class="prog" style="--w:{{ 84 - $i * 22 }}%;--k:{{ $i }}"></u></p>@endforeach</div>
                        <div class="card-ui">{!! $donut !!}</div></div>
            @endswitch
        </div>
    </div>
@endif
</div>
