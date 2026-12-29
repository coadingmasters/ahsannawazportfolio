<?php

namespace App\Support;

use App\Models\AlertDevice;
use App\Models\Setting;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\VAPID;
use Minishlink\WebPush\WebPush;
use Throwable;

/**
 * Alerts on the phone of the owner (web push).
 * The text is encrypted for the one device, so Google, Apple or Mozilla only pass it on and cannot read it.
 * The private key of this site is made on the server, stored locked, and never leaves it.
 */
class Alerts
{
    private const KEYS = 'alerts:keys';

    private const NAMES = 'alerts:names';

    /** More than this in one hour is a robot, not a customer. The messages themselves are always saved. */
    private const PER_HOUR = 40;

    /** Only the push services of the browsers. Nothing else may ever be called from here. */
    private const SERVICES = ['fcm.googleapis.com', 'push.services.mozilla.com', 'push.apple.com', 'notify.windows.com'];

    /** The public half, the browser needs it to sign up. Nothing when this server cannot make a key. */
    public static function publicKey(): ?string
    {
        try {
            return self::keys()['public'];
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    /** @return array{public: string, private: string} the private half still locked */
    private static function keys(): array
    {
        $read = fn () => json_decode((string) Setting::get(self::KEYS), true) ?: null;

        return $read() ?? Cache::lock('alerts-keys', 10)->block(6, function () use ($read) {
            if ($keys = $read()) {
                return $keys;
            }
            $new = VAPID::createVapidKeys();
            $keys = ['public' => $new['publicKey'], 'private' => Crypt::encryptString($new['privateKey'])];
            Setting::put(self::KEYS, json_encode($keys));

            return $keys;
        });
    }

    /** Is this the address of a real push service? */
    public static function known(string $endpoint): bool
    {
        $url = parse_url($endpoint);
        $host = Str::lower($url['host'] ?? '');

        return ($url['scheme'] ?? '') === 'https' && ! isset($url['user']) && ! isset($url['pass']) && in_array($url['port'] ?? 443, [443], true)
            && collect(self::SERVICES)->contains(fn ($name) => $host === $name || str_ends_with($host, '.'.$name));
    }

    /** May the name of a person stand on the locked screen? Off until the owner wants it. */
    public static function names(): bool
    {
        return Setting::get(self::NAMES) === '1';
    }

    public static function showNames(bool $on): void
    {
        Setting::put(self::NAMES, $on ? '1' : '0');
    }

    /** Tells the owner on the phone and on WhatsApp, after the page has answered the visitor. $type: see WhatsAppAlerts::TYPES. */
    public static function later(string $type, string $title, string $text, string $path, ?string $name = null): void
    {
        defer(function () use ($type, $title, $text, $path, $name) {
            self::send($title, $text, $path, $name);
            WhatsAppAlerts::send($type, $title, $text, $name);
        });
    }

    /**
     * Sends to every device, or to the given ones. Never throws: an alert must not break the form of a visitor.
     *
     * @return int how many push services took it
     */
    public static function send(string $title, string $text, string $path, ?string $name = null, ?iterable $devices = null): int
    {
        try {
            $devices = collect($devices ?? AlertDevice::all());
            if ($devices->isEmpty() || ! RateLimiter::attempt('alerts', self::PER_HOUR, fn () => true, 3600)) {
                return 0;
            }
            if ($name && self::names()) {
                $text = Str::limit(Str::squish($name), 60).' · '.$text;
            }
            $payload = json_encode(['title' => Str::limit($title, 80), 'text' => Str::limit($text, 180), 'url' => $path, 'tag' => (string) Str::ulid()], JSON_UNESCAPED_UNICODE);
            $push = self::service();

            return $devices->filter(fn (AlertDevice $device) => self::one($push, $device, $payload))->count();
        } catch (Throwable $e) {
            report($e);

            return 0;
        }
    }

    private static function one(WebPush $push, AlertDevice $device, string $payload): bool
    {
        try {
            $sent = $push->sendOneNotification(new Subscription($device->endpoint, $device->p256dh, $device->auth, 'aes128gcm'), $payload);
            // The browser was removed or the permission taken back: forget the device.
            if ($sent->isSubscriptionExpired()) {
                $device->delete();

                return false;
            }
            $device->update($sent->isSuccess() ? ['last_at' => now(), 'failed_at' => null] : ['failed_at' => now()]);

            return $sent->isSuccess();
        } catch (Throwable $e) {
            report($e);
            $device->update(['failed_at' => now()]);

            return false;
        }
    }

    private static function service(): WebPush
    {
        // The tests put their own one in place, so nothing leaves the computer there.
        if (app()->bound('alerts.push')) {
            return app('alerts.push');
        }
        $keys = self::keys();
        $site = config('app.url');

        return new WebPush(
            ['VAPID' => ['subject' => str_starts_with($site, 'https://') ? $site : 'https://ahsansystems.com', 'publicKey' => $keys['public'], 'privateKey' => Crypt::decryptString($keys['private'])]],
            ['TTL' => 86400, 'urgency' => 'high'],
            new Client(['timeout' => 8, 'connect_timeout' => 5, 'allow_redirects' => false, 'http_errors' => false]),
        );
    }
}
