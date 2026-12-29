<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Alerts;
use App\Support\Social;
use App\Support\WhatsAppAlerts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;

/** Alerts on the WhatsApp of the owner: connect, try, remove. */
class WhatsAppAlertController extends Controller
{
    public function save(Request $request): RedirectResponse
    {
        $old = WhatsAppAlerts::box();
        $request->merge(['wa_to' => Social::number($request->input('wa_to'))]);
        $data = $request->validateWithBag('wa', [
            'wa_to' => ['required', 'regex:/^[1-9]\d{8,14}$/'],
            'wa_phone' => ['required', 'regex:/^\d{5,25}$/'],
            'wa_account' => ['required', 'regex:/^\d{5,25}$/'],
            'wa_token' => [$old ? 'nullable' : 'required', 'string', 'max:1000', 'regex:/^[A-Za-z0-9_|.-]+$/'],
            'wa_types' => ['nullable', 'array'],
            'wa_types.*' => [Rule::in(array_keys(WhatsAppAlerts::TYPES))],
        ], [
            'wa_to.regex' => 'Please write the whole number, for example 0314 0525292.',
            'wa_phone.regex' => 'Only the digits of the ID.', 'wa_account.regex' => 'Only the digits of the ID.',
            'wa_token.regex' => 'This is not a whole access token. Please copy it again.',
        ], ['wa_to' => 'number', 'wa_phone' => 'Phone Number ID', 'wa_account' => 'Account ID', 'wa_token' => 'access token']);

        $wrong = WhatsAppAlerts::connect([
            'on' => $request->boolean('wa_on'), 'to' => $data['wa_to'], 'phone' => $data['wa_phone'], 'account' => $data['wa_account'],
            'token' => filled($data['wa_token'] ?? null) ? Crypt::encryptString($data['wa_token']) : $old['token'],
            'types' => array_values($data['wa_types'] ?? []), 'names' => $request->boolean('wa_names'),
        ]);
        if ($wrong) {
            return $this->back()->withInput($request->except('wa_token'))->withErrors(['wa_token' => $wrong], 'wa');
        }
        if (($old['to'] ?? null) !== $data['wa_to']) {
            // The phones hear about it, so nobody can send the alerts to another number in secret.
            defer(fn () => Alerts::send('WhatsApp alerts have a new number', 'It ends in '.substr($data['wa_to'], -4).'. Was it not you? Change it in Settings.', route('admin.settings.index', [], false).'#whatsapp'));
        }

        return $this->back()->with('success', WhatsAppAlerts::box()['ready'] ? 'Connected. Now send a test alert.' : 'Connected. Meta checks the text of the alerts now, this can take up to 24 hours.');
    }

    public function test(): RedirectResponse
    {
        $wrong = WhatsAppAlerts::test();

        return $this->back()->with($wrong ? 'error' : 'success', $wrong ?? 'WhatsApp took the test alert. It shows up in some seconds.');
    }

    public function destroy(): RedirectResponse
    {
        WhatsAppAlerts::forget();

        return $this->back()->with('success', 'The WhatsApp connection is removed.');
    }

    private function back(): RedirectResponse
    {
        return redirect()->to(route('admin.settings.index', [], false).'#whatsapp');
    }
}
