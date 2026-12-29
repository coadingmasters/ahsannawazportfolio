@extends('admin.layout')

@section('title', 'Settings')
@section('heading', 'Settings')
@section('crumb', 'Phone alerts, WhatsApp button, profile links, newsletter mailbox, package prices and your CV. Changes are live as soon as you save.')
@section('actions')
    <a href="{{ url('/') }}" class="btn btn-ghost" target="_blank" rel="noopener"><x-ai n="eyes"/> Preview Website</a>
@endsection

@section('content')
<div class="se-two">
    <form class="ash-card wk-form se-form" method="POST" action="{{ route('admin.settings.social') }}" data-guard>
        @csrf
        @if ($errors->any())<p class="wk-alert" role="alert">Not saved yet. Please check the marked {{ Str::plural('field', $errors->count()) }}.</p>@endif
        <header><div class="with-ico"><span class="tile"><x-soc n="whatsapp" class="ico"/></span><div><h2>WhatsApp Button</h2><p>It floats on every page. One click opens WhatsApp with your message.</p></div></div></header>
        <x-switch name="whatsapp_on" label="Show the button on the website" text="Visitors can write to you on WhatsApp" :on="$social['whatsapp_on']"/>
        <x-field name="whatsapp" label="WhatsApp Number" :value="$social['whatsapp'] ? App\Support\Social::pretty($social['whatsapp']) : ''" max="25" inputmode="tel" placeholder="0314 0525292" hint="Everyone can see this number. Leave it empty to hide WhatsApp everywhere."/>
        <x-field name="whatsapp_label" label="Small Text on the Button" :value="$social['whatsapp_label']" max="40" required/>
        <x-field name="whatsapp_message" label="Ready Message" :value="$social['whatsapp_message']" rows="3" best="200" max="300" required hint="On a project or an article the message also names it."/>

        <header class="se-next"><div class="with-ico"><span class="tile"><x-ai n="chain"/></span><div><h2>Profile Links</h2><p>In the footer, the menu and on the contact page. Empty ones are not shown.</p></div></div></header>
        @foreach (App\Support\Social::LINKS as $key => $name)
            <div class="se-link"><span><x-soc :n="$key"/></span><x-field :name="$key" :label="$name" type="url" :value="$social[$key]" max="300" placeholder="https://"/></div>
        @endforeach
        <button class="btn btn-primary se-save"><x-ai n="tick"/> Save Settings</button>
    </form>

    <div class="se-side">
        @include('admin.settings.alerts')
        @include('admin.settings.whatsapp')

        <section class="ash-card se-chat" aria-labelledby="chat-t">
            <h2 id="chat-t">Preview</h2>
            <p class="se-btn"><i><x-soc n="whatsapp"/></i><span><small data-show="whatsapp_label">{{ $social['whatsapp_label'] }}</small><b data-show="whatsapp">{{ $social['whatsapp'] ? App\Support\Social::pretty($social['whatsapp']) : 'Your number' }}</b></span></p>
            <p class="se-say" data-show="whatsapp_message">{{ $social['whatsapp_message'] }}</p>
            @if ($social['whatsapp'])<a class="btn btn-ghost" href="{{ App\Support\Social::chat($social) }}" target="_blank" rel="noopener">Test your number <x-ai n="out"/></a>@endif
        </section>

        @php
            $box = App\Support\Newsletter::box();
            $wrong = $errors->getBag('mail');
        @endphp
        <section class="ash-card" id="mail" aria-labelledby="mail-t">
            <h2 id="mail-t">Mailbox for the Newsletter</h2>
            <p>Your emails go out from this address. Your host shows the server and the port next to the mailbox.</p>
            <form class="wk-form se-mail" style="padding:0;margin-top:14px" method="POST" action="{{ route('admin.settings.mail') }}">
                @csrf
                @if ($box)<p class="on"><x-ai n="check"/> Ready to send</p>@endif
                <div class="wk-fields">
                    @foreach ([
                        ['mail_address', 'Email Address', 'email', $box['address'] ?? '', 'hello@your-domain.com'], ['mail_name', 'Name of the Sender', 'text', $box['name'] ?? 'Ahsan Nawaz', ''],
                        ['mail_host', 'Server', 'text', $box['host'] ?? 'smtp.hostinger.com', ''], ['mail_port', 'Port', 'number', $box['port'] ?? 465, ''],
                    ] as [$name, $label, $type, $value, $hold])
                        <div class="wf"><label for="{{ $name }}">{{ $label }} <i>*</i></label><input class="input" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" placeholder="{{ $hold }}" required autocomplete="off">@if ($wrong->has($name))<small class="field-error">{{ $wrong->first($name) }}</small>@endif</div>
                    @endforeach
                    <div class="wf wide"><label for="mail_password">Password of the Mailbox</label><input class="input" id="mail_password" name="mail_password" type="password" autocomplete="new-password" placeholder="{{ $box ? 'Saved. Write a new one only to change it.' : '' }}">@if ($wrong->has('mail_password'))<small class="field-error">{{ $wrong->first('mail_password') }}</small>@endif<small class="hint">It is stored locked and never shown again.</small></div>
                </div>
                <button class="btn btn-primary"><x-ai n="tick"/> Check and Save</button>
            </form>
            @if ($box)<form method="POST" action="{{ route('admin.settings.mail.forget') }}" data-confirm="Remove the mailbox? The newsletter cannot send emails then." style="margin-top:10px">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Remove the mailbox</button></form>@endif
        </section>

        <section class="ash-card" id="prices" aria-labelledby="pr-t">
            <h2 id="pr-t">Package Prices</h2>
            <p>The "From" prices on the <a class="se-a" href="{{ route('packages') }}" target="_blank" rel="noopener">Packages page</a>, in US dollars. An empty one says that the price comes with the quote.</p>
            @php $prices = App\Support\Packages::prices(); @endphp
            <form class="wk-form se-mail" style="padding:0;margin-top:14px" method="POST" action="{{ route('admin.settings.prices') }}">
                @csrf
                <div class="wk-fields">
                    @foreach (App\Support\Packages::offers() as $key => $offer)
                        <div class="wf"><label for="price-{{ $key }}">{{ $offer['name'] }}</label><input class="input" id="price-{{ $key }}" name="price[{{ $key }}]" type="number" min="1" max="1000000" step="1" value="{{ old("price.{$key}", $prices[$key] ?? '') }}" placeholder="No price">@if ($errors->getBag('prices')->has("price.{$key}"))<small class="field-error">{{ $errors->getBag('prices')->first("price.{$key}") }}</small>@endif</div>
                    @endforeach
                </div>
                <button class="btn btn-primary"><x-ai n="tick"/> Save Prices</button>
            </form>
        </section>

        <section class="ash-card" id="cost" aria-labelledby="ct-t">
            <h2 id="ct-t">Cost Tool Prices</h2>
            <p>What each part costs in the <a class="se-a" href="{{ route('cost') }}" target="_blank" rel="noopener">cost tool</a>, in US dollars. An empty field uses the grey price. The base of each kind follows your package price above, so both pages always say the same.</p>
            @php $costs = App\Support\Cost::saved(); $shown = []; @endphp
            <form class="wk-form se-mail" style="padding:0;margin-top:14px" method="POST" action="{{ route('admin.settings.cost') }}">
                @csrf
                @foreach (App\Support\Cost::kinds() as $kind)
                    <h3 style="margin:18px 0 10px;font-size:15px">{{ $kind['title'] }} <small style="font-weight:400">(base: ${{ number_format($kind['start']) }})</small></h3>
                    <div class="wk-fields">
                        @foreach (array_diff($kind['parts'], $shown) as $key)
                            @php $shown[] = $key; $part = config("cost.parts.{$key}"); @endphp
                            <div class="wf"><label for="part-{{ $key }}">{{ $part[0] }}</label><input class="input" id="part-{{ $key }}" name="part[{{ $key }}]" type="number" min="1" max="1000000" step="1" value="{{ old("part.{$key}", $costs[$key] ?? '') }}" placeholder="{{ $part[2] }}">@if ($errors->getBag('cost')->has("part.{$key}"))<small class="field-error">{{ $errors->getBag('cost')->first("part.{$key}") }}</small>@endif</div>
                        @endforeach
                    </div>
                @endforeach
                <button class="btn btn-primary"><x-ai n="tick"/> Save Prices</button>
            </form>
        </section>

        <section class="ash-card" aria-labelledby="cv-t">
            <h2 id="cv-t">Your CV</h2>
            <p>Every <b>Download CV</b> button on the website gives this file.@if (! $cvPath && $hasCv) Now it is the <a class="se-a" href="{{ route('cv.download') }}">standard CV</a>.@endif</p>
            @if ($cvPath)
                <div class="se-cv">
                    <span class="fup-tile"><i>PDF</i></span>
                    <p><b>{{ $cvName }}</b><small>{{ $cvSize ? number_format($cvSize / 1024, 0).' KB' : '' }}@if ($cvUploadedAt), uploaded {{ \Carbon\Carbon::parse($cvUploadedAt)->diffForHumans() }}@endif</small></p>
                    <a class="btn btn-ghost btn-sm" href="{{ route('cv.download') }}" target="_blank" rel="noopener">Open</a>
                    <form method="POST" action="{{ route('admin.settings.cv.delete') }}" data-confirm="Remove the current CV? The Download CV buttons will give the standard CV of the site.">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Remove</button>
                    </form>
                </div>
            @endif
            <form class="se-up" method="POST" action="{{ route('admin.settings.cv.upload') }}" enctype="multipart/form-data">
                @csrf
                <label for="cv">{{ $cvPath ? 'Replace it' : 'Upload your own' }}</label>
                <x-upload name="cv" say="Drop your CV here" badge="PDF" :max="5" accept="application/pdf,.pdf" required/>
                @error('cv')<small class="field-error">{{ $message }}</small>@enderror
                <button class="btn btn-primary" data-up-send="Uploading your CV"><x-ai n="upload"/> <span>{{ $cvPath ? 'Replace CV' : 'Upload CV' }}</span></button>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
    @js('js/admin-work.js')
    @js('js/admin-alerts.js')
@endpush
