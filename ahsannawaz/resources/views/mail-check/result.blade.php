{{-- The answer of the email check. js/mail-check.js puts it into the page. The words come from app/Support/Mail/MailCheck.php. --}}
@if (isset($r['error']))
<div class="mk-none" data-error>
    <h2 tabindex="-1">{{ $r['error'] === 'missing' ? 'I cannot find this domain' : 'No answer from this domain' }}</h2>
    <p>{{ $r['error'] === 'missing' ? "DNS says that {$r['domain']} does not exist. Please look if every letter is right." : "The DNS servers of {$r['domain']} do not answer right now. That can be a short problem or a fault in its DNS. Please try again in a few minutes." }}</p>
</div>
@else
@php
    // An address with special letters is shown the way people write it.
    $plain = fn (string $t) => str_replace($r['domain'], $r['shown'], $t);
    $words = ['good' => ['Fine', 'tick'], 'better' => ['Can be better', 'warn'], 'bad' => ['Not good', 'no'], 'unknown' => ['Please check', 'search']];
    $lanes = ['inbox' => ['Inbox', 'mail'], 'spam' => ['Spam folder', 'warn'], 'refused' => ['Refused', 'no']];
    $v = $r['verdict'];
    $steps = $r['free'] ? [] : $r['steps'];
@endphp
<div class="mk-answer {{ $v['state'] }}">
    <div class="mk-say">
        <p class="mk-for">Can somebody send emails as <b>{{ $r['shown'] }}</b>?</p>
        <h2 tabindex="-1">{{ $v['title'] }}</h2>
        <p>{{ $plain($v['text']) }}</p>
        @if ($r['free'])<p class="mk-free">This domain belongs to a mail service, so you cannot change it. Do you have a domain of your own, like the one of your website? Type that one.</p>@endif
        <p class="mk-do">@if ($steps)<a class="pk-btn" href="#mk-steps">{{ $v['state'] === 'open' ? 'Show Me the Fix' : 'Show Me the Next Step' }} <x-hi n="arrow"/></a>@endif<button type="button" data-share>Copy link to this check</button></p>
    </div>
    @if ($v['state'] !== 'unknown')
    <div class="mk-way" role="img" aria-label="A fake email from {{ $r['shown'] }} lands here: {{ $lanes[$v['lanes'][0]][0] }}. A fake from an invented name below it lands here: {{ $lanes[$v['lanes'][1]][0] }}.">
        <p>What your DNS asks for when a stranger writes as</p>
        @foreach ([Str::limit("boss@{$r['shown']}", 40), Str::limit("pay@billing.{$r['shown']}", 40)] as $i => $from)
            <div><span class="mk-env"><x-hi n="mail"/><b>{{ $from }}</b></span>
                <ul>@foreach ($lanes as $key => [$name, $icon])<li @class([$key, 'on' => $key === $v['lanes'][$i]])><x-hi :n="$icon"/>{{ $name }}</li>@endforeach</ul></div>
        @endforeach
        <small>Every mail service has its own filters too and decides in the end.</small>
    </div>
    @endif
</div>

@if ($steps)
<section class="mk-steps" id="mk-steps">
    <header><h3>{{ count($steps) === 1 ? 'One thing to do' : count($steps).' things to do, in this order' }}</h3>
        <p>{{ $r['host'] ? "Your DNS seems to be at {$r['host']}. Log in there and open the DNS settings of {$plain($r['zone'])}." : "Log in where your domain {$plain($r['zone'])} is registered and open its DNS settings.".($r['servers'] ? ' Your DNS servers are '.implode(', ', array_slice($r['servers'], 0, 2)).'.' : '') }}</p></header>
    <ol>
        @foreach ($steps as $s)
        <li data-step>
            <h4>{{ $s['title'] }}</h4>
            <p data-why>{{ $s['why'] }}</p>
            @if ($s['tool'] === 'spf')
            <fieldset class="mk-build" data-build><legend>Who sends emails for you?</legend>
                @foreach (config('mailcheck.builder') as $name => $part)<label><input type="checkbox" value="{{ $part }}" @checked(str_contains($s['value'], $part))><span>{{ $name }}</span></label>@endforeach
                <small>Your service is not here? It shows its own "include" line in its help. Also remember your shop, your newsletter and your website.</small>
            </fieldset>
            @elseif ($s['tool'] === 'dmarc')
            <p class="mk-mail"><label for="mk-rua">Where should the reports go?</label><input id="mk-rua" type="email" data-rua="{{ Str::match('/rua=mailto:([^;,\s]+)/', $s['value']) }}" value="{{ Str::match('/rua=mailto:([^;,\s]+)/', $s['value']) }}" autocomplete="off" spellcheck="false"><small>This mailbox must exist, best at this same domain: another domain has to allow it in its DNS first. The reports are files for computers. A DMARC report service can read them for you.</small></p>
            @endif
            @if ($s['value'])
            <dl class="mk-line">
                <div><dt>{{ $s['new'] ? 'Add a line' : 'Change the line' }}</dt><dd>TXT</dd></div>
                <div><dt>Name or host</dt><dd><code data-host>{{ $s['host'] }}</code></dd></div>
                <div class="v"><dt>Value</dt><dd><code data-value>{{ $s['value'] }}</code><button type="button" data-copy><x-hi n="copy"/><span>Copy</span></button></dd></div>
            </dl>
            @endif
            @if ($s['link'])<p><a class="cc-more" href="{{ $s['link'] }}" target="_blank" rel="noopener" data-link>The official guide <x-hi n="arrow"/></a></p>@endif
        </li>
        @endforeach
    </ol>
    <p class="mk-send"><span><b>Somebody else does your DNS?</b> Copy everything as a message and send it to them.</span><button type="button" class="mk-btn" data-letter="{{ $r['zone'] }}">Copy the Message</button></p>
</section>
@elseif (! $r['free'])
<p class="mk-well"><b>Nothing to do.</b> Your DNS is set up well against fakes. Look again when you start to use a new service that sends emails for you.</p>
@endif

<section class="mk-list">
    <header><h3>{{ $r['good'] }} of {{ count($r['items']) }} are fine</h3></header>
    <ul>
        @foreach ($r['items'] as $i)
        <li class="st-{{ $i['state'] }}">
            <i aria-hidden="true"><x-hi :n="$words[$i['state']][1]"/></i>
            <div class="n"><b>{{ $i['name'] }}</b><small>{{ $plain($i['about']) }}</small></div>
            <div class="t"><b>{{ $i['head'] }}</b><p>{{ $i['text'] }}</p>
                @if ($i['notes'])@if (count($i['notes']) > 2)<details><summary>Show all {{ count($i['notes']) }}</summary>@endif<ul>@foreach ($i['notes'] as $note)<li>{{ $note }}</li>@endforeach</ul>@if (count($i['notes']) > 2)</details>@endif @endif
            </div>
            <span class="s">{{ $words[$i['state']][0] }}</span>
        </li>
        @endforeach
    </ul>
</section>

<div class="mk-two">
    @unless ($r['quiet'])
    <section class="mk-ready"><h3>Ready for the big mail services?</h3>
        <ul>@foreach ($r['ready'] as [$name, $text, $state])<li class="st-{{ $state }}"><b>{{ $name }}</b><span class="s"><x-hi :n="$words[$state][1]"/>{{ ['good' => 'DNS is ready', 'bad' => 'Not ready', 'unknown' => 'Check DKIM first'][$state] }}</span><p>{{ $text }}</p></li>@endforeach</ul>
        <p>Newsletters also need a one-click unsubscribe and few spam complaints. DNS cannot show that.</p>
    </section>
    @endunless
    <section class="mk-extra"><h3>Good to have, not needed</h3>
        <ul>@foreach ($r['extras'] as [$name, $text, $on])<li><b>{{ $name }}</b><span>{{ $text }}</span><em>{{ $on ? 'On' : 'Off' }}</em></li>@endforeach</ul>
    </section>
</div>

<details class="mk-raw"><summary>For your developer: what DNS says <x-hi n="right"/></summary>
    @foreach ($r['raw'] as [$kind, $name, $line])<div><b>{{ $kind }}</b><span>{{ $name }}</span><code>{{ Str::limit($line, 700) }}</code></div>@endforeach
    @if (count($r['tree']) > 1)
    <h4>Your SPF line, step by step: {{ $r['lookups'] }} of 10 lookups</h4>
    <ol class="mk-tree">@foreach ($r['tree'] as $t)<li style="--d:{{ min($t['depth'], 6) }}"><code>{{ Str::limit($t['text'], 90) }}</code>@if ($t['cost'])<em>1 lookup</em>@endif @if ($t['note'])<span>{{ Str::limit($t['note'], 160) }}</span>@endif</li>@endforeach</ol>
    @endif
    <p>Asked on <time datetime="{{ $r['at'] }}">{{ Illuminate\Support\Carbon::parse($r['at'])->format('F j, Y, H:i') }} {{ config('app.timezone') }}</time>. A change in DNS can take some hours until everybody sees it.</p>
</details>

@unless ($r['free'])
<p class="mk-help"><span><b>{{ $steps ? 'Do you want me to set it up?' : 'Do your emails still land in spam?' }}</b> I set up SPF, DKIM and DMARC and look at your first real emails.</span><a class="pk-btn burg" href="{{ route('book') }}">Talk to Me, Free <x-hi n="arrow"/></a><a class="cc-more" href="{{ route('service', 'postal-smtp') }}">How I set up email <x-hi n="arrow"/></a></p>
@endunless
@endif
