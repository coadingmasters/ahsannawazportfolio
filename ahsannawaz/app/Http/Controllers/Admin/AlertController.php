<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlertDevice;
use App\Support\Alerts;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Alerts on the phone: add this device, try it, remove a device. */
class AlertController extends Controller
{
    private const MOST = 10;

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:1500', fn ($field, $value, $fail) => Alerts::known((string) $value) || $fail('This browser uses an unknown push service.')],
            'keys.p256dh' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{80,100}=*$/'],
            'keys.auth' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{16,40}=*$/'],
        ]);
        $hash = hash('sha256', $data['endpoint']);
        $old = AlertDevice::where('hash', $hash)->first();
        if (! $old && AlertDevice::count() >= self::MOST) {
            return response()->json(['message' => 'You already have '.self::MOST.' devices. Please remove one first.'], 422);
        }

        $device = AlertDevice::updateOrCreate(['hash' => $hash], [
            'user_id' => $request->user()->id, 'name' => $this->name((string) $request->userAgent()),
            'endpoint' => $data['endpoint'], 'p256dh' => $data['keys']['p256dh'], 'auth' => $data['keys']['auth'],
        ]);
        if (! $old) {
            // The other devices hear about it, so nobody can add one in secret.
            $others = AlertDevice::whereKeyNot($device->id)->get();
            $others->isEmpty() || defer(fn () => Alerts::send('New device added', $device->name.' gets your alerts now. Was it not you? Remove it in Settings.', $this->page(), null, $others));
        }

        return response()->json(['ok' => Alerts::send('Alerts are on', 'New messages and booked calls show up here from now on.', $this->page(), null, [$device]) === 1]);
    }

    public function test(): RedirectResponse
    {
        $count = Alerts::send('Test alert', 'It works. A real message looks like this one.', $this->page());

        return $this->back()->with($count ? 'success' : 'error', $count ? "Sent to {$count} ".str('device')->plural($count).'. It shows up in some seconds.' : 'The alert could not be sent. Please turn the alerts on again on your phone.');
    }

    public function names(Request $request): RedirectResponse
    {
        $request->validate(['alert_names' => ['required', Rule::in(['0', '1'])]]);
        Alerts::showNames($request->boolean('alert_names'));

        return $this->back()->with('success', 'Saved.');
    }

    public function destroy(AlertDevice $device): RedirectResponse
    {
        $device->delete();

        return $this->back()->with('success', 'The device is removed. It gets no more alerts.');
    }

    private function back(): RedirectResponse
    {
        return redirect()->to($this->page());
    }

    private function page(): string
    {
        return route('admin.settings.index', [], false).'#alerts';
    }

    /** "Android phone, Chrome" */
    private function name(string $agent): string
    {
        $first = fn (array $list, string $else) => collect($list)->first(fn ($name, $sign) => str_contains($agent, $sign), $else);

        return $first(['iPhone' => 'iPhone', 'iPad' => 'iPad', 'Android' => 'Android phone', 'Windows' => 'Windows computer', 'Macintosh' => 'Mac', 'Linux' => 'Linux computer'], 'Device').', '
            .$first(['Edg' => 'Edge', 'OPR' => 'Opera', 'SamsungBrowser' => 'Samsung Internet', 'Firefox' => 'Firefox', 'Chrome' => 'Chrome', 'Safari' => 'Safari', 'iPhone' => 'home screen app'], 'browser');
    }
}
