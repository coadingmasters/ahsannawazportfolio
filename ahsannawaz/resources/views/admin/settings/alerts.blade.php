{{-- Alerts on the phone of the owner. Motion and sign-up: public/js/admin-alerts.js, sending: App\Support\Alerts. --}}
@php $devices = App\Models\AlertDevice::latest('id')->get(); $key = App\Support\Alerts::publicKey(); @endphp
<section class="ash-card se-al" id="alerts" aria-labelledby="al-t" data-key="{{ $key }}" data-save="{{ route('admin.alerts.store') }}" data-worker="/admin-sw.js?v={{ filemtime(public_path('admin-sw.js')) }}">
    <h2 id="al-t"><x-ai n="bell"/> Phone Alerts</h2>
    <p>Your phone tells you at once about a new message, a booked, moved or cancelled call and a new newsletter reader. It also works when this page is closed.</p>

    <div data-say="off" hidden>
        <button type="button" class="btn btn-primary" data-turn-on><x-ai n="bell"/> Turn On Alerts on This Device</button>
        <small>Open this page on your phone, press the button and choose "Allow".</small>
    </div>
    <p class="al-ok" data-say="on" hidden><x-ai n="check"/> Alerts are on for this device</p>
    <p class="al-no" data-say="blocked" hidden>Your browser blocks alerts from this site. Press the sign left of the address, open the permissions, allow notifications and load this page again.</p>
    <div class="al-no" data-say="apple" hidden>
        <b>On an iPhone, four steps:</b>
        <ol><li>Open this page in Safari and press the Share button.</li><li>Choose "Add to Home Screen".</li><li>Open the new "Ahsan Admin" icon and sign in.</li><li>Come back to Settings and turn the alerts on.</li></ol>
    </div>
    <p class="al-no" data-say="cannot" hidden>This browser cannot show alerts. Please use Chrome on Android, or the home screen app on an iPhone.</p>
    @if (! $key)<p class="al-no">This server cannot make the key for the alerts. Please tell your developer: OpenSSL is not set up.</p>@endif
    <p class="field-error" data-wrong role="alert" hidden></p>
    <noscript><p class="al-no">Please switch on JavaScript to turn on the alerts.</p></noscript>

    @if ($devices->isNotEmpty())
        <ul class="al-list" aria-label="Devices with alerts">
            @foreach ($devices as $device)
                <li data-hash="{{ $device->hash }}">
                    <span><b>{{ $device->name }} <em>this device</em></b><small @class(['bad' => $device->failed_at])>{{ $device->failed_at ? 'The last alert did not arrive' : ($device->last_at ? 'Last alert '.$device->last_at->diffForHumans() : 'Added '.$device->created_at->diffForHumans()) }}</small></span>
                    <form method="POST" action="{{ route('admin.alerts.destroy', $device) }}" data-confirm="Remove this device? It gets no more alerts.">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" aria-label="Remove {{ $device->name }}">Remove</button></form>
                </li>
            @endforeach
        </ul>
        <form method="POST" action="{{ route('admin.alerts.test') }}">@csrf<button class="btn btn-ghost"><x-ai n="send"/> Send a Test Alert</button></form>
        <form class="wk-form al-names" method="POST" action="{{ route('admin.alerts.names') }}">
            @csrf
            <x-switch name="alert_names" label="Show the name of the person" text="Off is safer: others can read your locked screen" :on="App\Support\Alerts::names()"/>
            <button class="btn btn-ghost btn-sm">Save</button>
        </form>
    @endif
    <small class="al-safe"><x-ai n="lock"/> Encrypted for your device only. The text of a message and email addresses are never in an alert.</small>
</section>
