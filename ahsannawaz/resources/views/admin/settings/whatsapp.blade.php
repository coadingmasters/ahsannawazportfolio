{{-- Alerts on the WhatsApp of the owner. Sending: App\Support\WhatsAppAlerts. --}}
@php
    $wa = App\Support\WhatsAppAlerts::box();
    $bad = $errors->getBag('wa');
    $mine = $wa['to'] ?? $social['whatsapp'];
    $picked = $bad->any() ? (array) old('wa_types', []) : ($wa['types'] ?? ['message', 'call']);
@endphp
<section class="ash-card se-al" id="whatsapp" aria-labelledby="wa-t">
    <h2 id="wa-t"><x-soc n="whatsapp" class="ico"/> WhatsApp Alerts</h2>
    <p>The same alerts as a WhatsApp message on your own number, over the official service of Meta.</p>

    @if (! $wa)
        <p class="al-no">Not connected yet. You do the steps below one time.</p>
    @elseif ($wa['wrong'])
        <p class="al-no" role="alert"><b>The last alert did not go out.</b> {{ $wa['wrong'] }}</p>
    @elseif (! $wa['on'])
        <p class="al-no">Connected, but switched off.</p>
    @elseif (! $wa['ready'])
        <p class="al-no">Connected. Meta checks the text of the alerts, this can take up to 24 hours. Then press "Send a Test Alert".</p>
    @else
        <p class="al-ok"><x-ai n="check"/> WhatsApp alerts are on @if ($wa['last_at'])<small>last one {{ \Carbon\Carbon::parse($wa['last_at'])->diffForHumans() }}</small>@endif</p>
    @endif

    <details class="al-how" @if (! $wa) open @endif>
        <summary>How to connect, one time</summary>
        <ol>
            <li>Open <a class="se-a" href="https://developers.facebook.com/apps/" target="_blank" rel="noopener noreferrer">Meta for Developers</a>, sign in with Facebook and create an app with WhatsApp.</li>
            <li>Open "API Setup" of WhatsApp. Meta gives you a test number as the sender. Under "To" add your own WhatsApp number and confirm the code.</li>
            <li>Copy the <b>Phone Number ID</b> and the <b>WhatsApp Business Account ID</b> from that page.</li>
            <li>Open <a class="se-a" href="https://business.facebook.com/settings/" target="_blank" rel="noopener noreferrer">Business Settings</a>, "System users", add one, and assign it your app and your WhatsApp account with full control.</li>
            <li>Press "Generate token" and tick <b>whatsapp_business_messaging</b> and <b>whatsapp_business_management</b>. Take the longest time on offer. When the token ends, this card tells you.</li>
            <li>Paste all three here and press "Check and Save". The site hands in the text of the alerts to Meta by itself.</li>
        </ol>
    </details>

    <form class="wk-form se-mail al-wa" method="POST" action="{{ route('admin.alerts.whatsapp') }}">
        @csrf
        <x-switch name="wa_on" label="Send alerts to my WhatsApp" text="You can switch it off at any time" :on="$wa['on'] ?? true"/>
        <div class="wk-fields">
            @foreach ([
                ['wa_to', 'Your WhatsApp Number', $mine ? App\Support\Social::pretty($mine) : '', 'tel', '0314 0525292'],
                ['wa_phone', 'Phone Number ID', $wa['phone'] ?? '', 'numeric', 'Only digits'],
                ['wa_account', 'WhatsApp Business Account ID', $wa['account'] ?? '', 'numeric', 'Only digits'],
            ] as [$name, $label, $value, $mode, $hold])
                <div class="wf wide"><label for="{{ $name }}">{{ $label }} <i>*</i></label><input class="input" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" inputmode="{{ $mode }}" placeholder="{{ $hold }}" maxlength="30" required autocomplete="off">@if ($bad->has($name))<small class="field-error">{{ $bad->first($name) }}</small>@endif</div>
            @endforeach
            <div class="wf wide"><label for="wa_token">Access Token @if (! $wa)<i>*</i>@endif</label><input class="input" id="wa_token" name="wa_token" type="password" maxlength="1000" autocomplete="new-password" placeholder="{{ $wa ? 'Saved. Paste a new one only to change it.' : '' }}" @required(! $wa)>@if ($bad->has('wa_token'))<small class="field-error" role="alert">{{ $bad->first('wa_token') }}</small>@endif<small class="hint">It is stored locked and never shown again. Never send it to anybody.</small></div>
        </div>
        <fieldset class="al-types">
            <legend>Tell me about</legend>
            @foreach (App\Support\WhatsAppAlerts::TYPES as $key => $label)
                <label><input type="checkbox" name="wa_types[]" value="{{ $key }}" @checked(in_array($key, $picked, true))> <span>{{ $label }}</span></label>
            @endforeach
        </fieldset>
        <x-switch name="wa_names" label="Show the name of the person" text="Off is safer: Meta can read the text of these messages" :on="$wa['names'] ?? false"/>
        <button class="btn btn-primary"><x-ai n="tick"/> Check and Save</button>
    </form>

    @if ($wa)
        <div class="al-row">
            <form method="POST" action="{{ route('admin.alerts.whatsapp.test') }}">@csrf<button class="btn btn-ghost"><x-ai n="send"/> Send a Test Alert</button></form>
            <form method="POST" action="{{ route('admin.alerts.whatsapp.destroy') }}" data-confirm="Remove the WhatsApp connection? You get no more alerts there.">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Remove</button></form>
        </div>
    @endif
    <small class="al-safe"><x-ai n="lock"/> The words a visitor wrote and email addresses are never in an alert. Meta can charge a small price per message.</small>
</section>
