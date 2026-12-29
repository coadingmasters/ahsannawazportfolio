<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Throwable;

/**
 * The same alerts on the WhatsApp of the owner, over the official WhatsApp Business service of Meta (Cloud API).
 * Meta lets a business write first only with a text it has approved, so the site hands in its text by itself.
 */
class WhatsAppAlerts
{
    private const KEY = 'alerts:whatsapp';

    /** The only address this class ever calls. */
    private const META = 'https://graph.facebook.com/v27.0/';

    private const TEMPLATE = 'website_alert';

    private const LANGUAGE = 'en_US';

    /** Each message can cost money: above this a robot is at work. The messages themselves are always saved. */
    private const PER_DAY = 60;

    public const TYPES = ['message' => 'New messages', 'call' => 'Calls: booked, moved, cancelled', 'reader' => 'New newsletter readers'];

    /** @return array{on: bool, to: string, phone: string, account: string, token: string, types: array, names: bool, ready: bool, wrong: ?string, last_at: ?string}|null */
    public static function box(): ?array
    {
        return json_decode((string) rescue(fn () => Setting::get(self::KEY), null, false), true) ?: null;
    }

    public static function forget(): void
    {
        Setting::forget(self::KEY);
    }

    /** Checks the connection and hands in the text. Saves only what works; gives back what is wrong. */
    public static function connect(array $box): ?string
    {
        try {
            $number = self::meta($box)->get($box['phone'], ['fields' => 'display_phone_number']);
            if (! $number->successful() || blank($number->json('display_phone_number'))) {
                return self::why($number);
            }
            $status = self::status($box);
            if ($status instanceof Response) {
                return self::why($status);
            }
            if ($status === null) {
                $made = self::meta($box)->post($box['account'].'/message_templates', self::text());
                if (! $made->successful()) {
                    return self::why($made);
                }
                $status = (string) $made->json('status');
            }
            Setting::put(self::KEY, json_encode(['ready' => $status === 'APPROVED', 'wrong' => null, 'last_at' => null] + $box));

            return null;
        } catch (Throwable $e) {
            report($e);

            return 'Meta did not answer. Please try again in some minutes.';
        }
    }

    /** An alert of the site. Never throws: it must not break the form of a visitor. */
    public static function send(string $type, string $title, string $text, ?string $name = null): bool
    {
        $box = self::box();
        if (! $box || ! $box['on'] || ! in_array($type, $box['types'], true) || ! RateLimiter::attempt('alerts-whatsapp', self::PER_DAY, fn () => true, 86400)) {
            return false;
        }

        return self::write($box, $title, $name && $box['names'] ? Str::limit(Str::squish($name), 60).', '.$text : $text) === null;
    }

    /** A try from the settings. Gives back what is wrong. */
    public static function test(): ?string
    {
        return ($box = self::box()) ? self::write($box, 'Test alert', 'It works. A real alert looks like this one') : 'Please save the connection first.';
    }

    private static function write(array $box, string $title, string $text): ?string
    {
        try {
            $sent = self::meta($box)->post($box['phone'].'/messages', [
                'messaging_product' => 'whatsapp', 'recipient_type' => 'individual', 'to' => $box['to'], 'type' => 'template',
                'template' => ['name' => self::TEMPLATE, 'language' => ['code' => self::LANGUAGE], 'components' => [[
                    'type' => 'body',
                    'parameters' => array_map(fn ($part) => ['type' => 'text', 'text' => Str::limit(Str::squish($part), 180)], [$title, $text]),
                ]]],
            ]);
            $wrong = $sent->successful() ? null : self::why($sent);
        } catch (Throwable $e) {
            report($e);
            $wrong = 'Meta did not answer. Please try again in some minutes.';
        }
        // Read again: the settings may have changed while Meta was answering.
        rescue(function () use ($wrong, $box) {
            if (($now = self::box()) && $now['token'] === $box['token']) {
                Setting::put(self::KEY, json_encode(['wrong' => $wrong] + ($wrong ? [] : ['ready' => true, 'last_at' => now()->toDateTimeString()]) + $now));
            }
        });

        return $wrong;
    }

    /** What Meta says about the text: its status, null when it is not there yet, or the answer when something is wrong. */
    private static function status(array $box): Response|string|null
    {
        $list = self::meta($box)->get($box['account'].'/message_templates', ['name' => self::TEMPLATE, 'fields' => 'name,language,status']);

        return $list->successful()
            ? collect($list->json('data'))->first(fn ($one) => ($one['name'] ?? '') === self::TEMPLATE && ($one['language'] ?? '') === self::LANGUAGE)['status'] ?? null
            : $list;
    }

    /** The text that Meta approves once. */
    private static function text(): array
    {
        return [
            'name' => self::TEMPLATE, 'language' => self::LANGUAGE, 'category' => 'UTILITY', 'parameter_format' => 'positional',
            'components' => [
                ['type' => 'BODY', 'text' => "There is something new on your website ahsansystems.com.\n\nWhat: {{1}}\nDetails: {{2}}\n\nOpen your admin area to read it and to answer.",
                    'example' => ['body_text' => [['New message', 'Custom CRM project, within 1 month']]]],
                ['type' => 'BUTTONS', 'buttons' => [['type' => 'URL', 'text' => 'Open Admin', 'url' => 'https://ahsansystems.com/admin/dashboard']]],
            ],
        ];
    }

    private static function meta(array $box): PendingRequest
    {
        return Http::baseUrl(self::META)->withToken(Crypt::decryptString($box['token']))->acceptJson()->asJson()->timeout(8)->connectTimeout(5)->withoutRedirecting();
    }

    /** The errors of Meta in simple words. */
    private static function why(Response $answer): string
    {
        $code = (int) $answer->json('error.code');

        return match ($code) {
            190, 0 => 'Meta does not accept the access token. It is wrong or too old. Please make a new one.',
            3, 10, 200, 131005 => 'The access token is missing a permission: whatsapp_business_messaging and whatsapp_business_management are needed, and the WhatsApp account must be assigned to the system user.',
            100 => 'Meta does not know one of the two IDs. Please copy the Phone Number ID and the WhatsApp Business Account ID again.',
            131030 => 'Meta does not allow this receiver yet. Add your number under "To" in the API Setup page of Meta.',
            131026 => 'This number cannot get the message. Is WhatsApp active on it?',
            131042 => 'Meta asks for a payment method in your WhatsApp account.',
            132001 => 'Meta has not approved the text of the alerts yet. This can take up to 24 hours. Please try again later.',
            132015, 132016 => 'Meta has paused the text of the alerts. Please look in the WhatsApp Manager of Meta.',
            4, 80007, 130429, 131048, 131056 => 'Too many messages in a short time. Please try again later.',
            default => "Meta answered with error {$code}. Please look in the WhatsApp Manager of Meta.",
        };
    }
}
