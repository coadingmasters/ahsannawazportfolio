<?php

namespace App\Support;

use App\Models\Campaign;
use App\Models\CampaignSend;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Subscriber;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/** Writes and sends the emails of the blog, a few at a time. There is no cron job on the server. */
class Newsletter
{
    public const MAIL = 'newsletter_mail';

    public const AUTO = 'newsletter_auto';

    private const DUE = 'newsletter:look';

    private const PAUSE = 'newsletter:pause';

    /* ── The mailbox ── */

    /** What was saved under Settings, the password still locked. */
    public static function box(): array
    {
        return json_decode((string) Setting::get(self::MAIL), true) ?: [];
    }

    /** Can this site send emails at all? */
    public static function ready(): bool
    {
        return self::box() !== [] || (app()->runningUnitTests() && config('mail.default') === 'array')
            || (! in_array(config('mail.default'), ['log', 'array'], true) && ! Str::endsWith((string) config('mail.from.address'), 'example.com'));
    }

    /** @return array{0: string, 1: string} address and name of the sender */
    public static function from(): array
    {
        $box = self::box();

        return [$box['address'] ?? config('mail.from.address'), $box['name'] ?? 'Ahsan Nawaz'];
    }

    private static function mailer(?array $box = null): Mailer
    {
        $box ??= self::box();

        return $box === [] ? Mail::mailer() : Mail::build([
            'transport' => 'smtp',
            'scheme' => (int) $box['port'] === 465 ? 'smtps' : 'smtp',
            'host' => $box['host'],
            'port' => (int) $box['port'],
            'username' => $box['address'],
            'password' => Crypt::decryptString($box['password']),
            'timeout' => 12,
        ]);
    }

    /** Signs in to the mailbox. Gives the reason when that does not work. */
    public static function check(array $box): ?string
    {
        try {
            $transport = self::mailer($box)->getSymfonyTransport();
            $transport->start();
            $transport->stop();

            return null;
        } catch (Throwable $e) {
            return str_contains($e->getMessage(), '535') || str_contains(Str::lower($e->getMessage()), 'authenticat')
                ? 'The mail server does not accept this address and password.'
                : 'The mail server does not answer. Please check the server name and the port.';
        }
    }

    /* ── Automatic emails ── */

    /** kind => since when it is on. */
    public static function auto(): array
    {
        return json_decode((string) Setting::get(self::AUTO), true) ?: [];
    }

    public static function toggle(string $kind): bool
    {
        $auto = self::auto();
        $on = ! isset($auto[$kind]);

        if ($on) {
            $auto[$kind] = now()->toDateTimeString();
        } else {
            unset($auto[$kind]);
            CampaignSend::whereNull('sent_at')->whereRelation('campaign', 'kind', $kind)->delete();
            Campaign::where('kind', $kind)->where('status', 'sending')->update(['status' => 'stopped']);
        }
        Setting::put(self::AUTO, json_encode($auto));
        Cache::forget(self::DUE);

        return $on;
    }

    /** The text of an automatic email, made on first use. */
    public static function template(string $kind): Campaign
    {
        [$subject, $preview, $body] = config("newsletter.texts.{$kind}");

        return Campaign::firstOrCreate(['kind' => $kind, 'status' => 'auto'], compact('subject', 'preview', 'body'));
    }

    public static function welcome(Subscriber $subscriber): void
    {
        if (isset(self::auto()['welcome']) && self::ready()) {
            CampaignSend::firstOrCreate(['campaign_id' => self::template('welcome')->id, 'subscriber_id' => $subscriber->id]);
            Cache::forget(self::DUE);
            defer(fn () => self::work(2));
        }
    }

    /* ── Sending ── */

    /** Puts everyone on the list in the queue of this email. */
    public static function start(Campaign $campaign): int
    {
        // Two starts at the same moment: only one wins.
        if (! Campaign::whereKey($campaign->id)->whereIn('status', ['draft', 'scheduled'])->update(['status' => 'sending'])) {
            return 0;
        }

        Subscriber::active()->select('id')->chunkById(500, fn ($people) => CampaignSend::insertOrIgnore($people->map(fn ($person) => [
            'campaign_id' => $campaign->id, 'subscriber_id' => $person->id, 'token' => Str::random(40), 'created_at' => now(), 'updated_at' => now(),
        ])->all()));
        Cache::forget(self::DUE);

        return $campaign->sends()->count();
    }

    /** After a visit to the website: looks once a minute if something is due. */
    public static function nudge(): void
    {
        if (Cache::add(self::DUE, 1, 60)) {
            defer(fn () => self::work());
        }
    }

    /** One step. Gives the number of emails that are still waiting. */
    public static function work(?int $most = null): int
    {
        if (! self::ready()) {
            return 0;
        }
        if (self::paused()) {
            return self::waiting()->count();
        }

        $lock = Cache::lock('newsletter:work', 120);
        if (! $lock->get()) {
            return self::waiting()->count();
        }

        try {
            self::prepare();
            $free = config('newsletter.per_hour') - CampaignSend::where('sent_at', '>', now()->subHour())->count();
            $list = self::waiting()->with('campaign.post', 'subscriber')->orderBy('id')->take(max(0, min($free, $most ?? config('newsletter.step'))))->get();

            foreach ($list as $send) {
                // Left the list in the meantime.
                if (! $send->subscriber || $send->subscriber->left_at) {
                    $send->delete();

                    continue;
                }
                try {
                    self::post($send->campaign, $send->subscriber, $send);
                    $send->update(['sent_at' => now()]);
                } catch (Throwable $e) {
                    report($e);
                    // This one address does not exist or takes no emails.
                    if (in_array($e->getCode(), [501, 550, 551, 552, 553], true)) {
                        $send->update(['failed' => true]);

                        continue;
                    }
                    // The mail server itself has a problem, so everybody waits a little.
                    Cache::put(self::PAUSE, 1, 600);
                    break;
                }
            }

            Campaign::where('status', 'sending')->whereDoesntHave('sends', fn ($q) => $q->whereNull('sent_at')->where('failed', false))
                ->update(['status' => 'sent', 'sent_at' => now()]);

            return self::waiting()->count();
        } finally {
            $lock->release();
        }
    }

    /** The mail server refused the last email, the next try is in some minutes. */
    public static function paused(): bool
    {
        return Cache::has(self::PAUSE);
    }

    private static function waiting()
    {
        return CampaignSend::whereNull('sent_at')->where('failed', false)->whereHas('campaign', fn ($q) => $q->whereIn('status', ['sending', 'auto']));
    }

    /** Starts what is due: planned emails, new articles, quiet readers. */
    private static function prepare(): void
    {
        Campaign::where('status', 'scheduled')->where('send_at', '<=', now())->get()->each(fn ($campaign) => self::start($campaign));
        $auto = self::auto();

        if (isset($auto['article'])) {
            Post::published()->whereBetween('published_at', [$auto['article'], now()->subMinutes(10)])
                ->whereNotIn('id', Campaign::whereNotNull('post_id')->where('kind', 'article')->select('post_id'))->get()
                ->each(function (Post $post) {
                    $text = self::template('article');
                    self::start(Campaign::create(['kind' => 'article', 'subject' => Str::limit("{$text->subject}: {$post->title}", 147), 'preview' => $text->preview, 'body' => $text->body, 'post_id' => $post->id]));
                });
        }

        if (isset($auto['back'])) {
            $line = now()->subDays(config('newsletter.quiet_days'));
            $text = self::template('back');
            Subscriber::active()->where('created_at', '<', $line)->where(fn ($q) => $q->whereNull('seen_at')->orWhere('seen_at', '<', $line))
                // Only people who got at least three emails can be "quiet", and only once.
                ->whereIn('id', CampaignSend::whereNotNull('sent_at')->select('subscriber_id')->groupBy('subscriber_id')->havingRaw('COUNT(*) >= 3'))
                ->whereNotIn('id', $text->sends()->whereNotNull('subscriber_id')->select('subscriber_id'))
                ->take(20)->get()->each(fn ($person) => $text->sends()->create(['subscriber_id' => $person->id]));
        }
    }

    /** Sends one email. Without $send it is a test and nothing is counted. */
    public static function post(Campaign $campaign, Subscriber $person, ?CampaignSend $send = null): void
    {
        $html = self::html($campaign, $person, $send);
        $leave = $person->token ? route('newsletter.leave', $person->token) : null;

        self::mailer()->html($html, function ($mail) use ($campaign, $person, $html, $leave, $send) {
            [$address, $name] = self::from();
            $mail->from($address, $name)->to($person->email)->subject(($send ? '' : '[Test] ').self::name($campaign->subject, $person));
            $mail->getSymfonyMessage()->text(self::plain($html));
            if ($send && $leave) {
                $mail->getHeaders()->addTextHeader('List-Unsubscribe', "<{$leave}>");
                $mail->getHeaders()->addTextHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
            }
        });
    }

    /** One email outside of the newsletter: a booked call, a new message. $reply is [address, name], $ics a calendar entry. */
    public static function letter(string $to, string $subject, string $html, ?array $reply = null, ?string $ics = null): bool
    {
        if (! self::ready()) {
            return false;
        }

        try {
            self::mailer()->html($html, function ($mail) use ($to, $subject, $html, $reply, $ics) {
                $mail->from(...self::from())->to($to)->subject($subject);
                if ($reply) {
                    $mail->replyTo(...$reply);
                }
                if ($ics) {
                    $mail->attachData($ics, 'call.ics', ['mime' => 'text/calendar; charset=utf-8; method=PUBLISH']);
                }
                $mail->getSymfonyMessage()->text(self::plain($html));
            });

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    /* ── The text ── */

    public static function html(Campaign $campaign, Subscriber $person, ?CampaignSend $send = null): string
    {
        $post = $campaign->post ?? (str_contains((string) $campaign->body, '[article]') ? Post::published()->latestFirst()->first() : null);
        $body = self::name(PostHtml::clean($campaign->body), $person, true);
        // Empty lines at the end only make the email longer.
        $body = preg_replace('~(<p>(\s|<br\s*/?>|&nbsp;|\x{00A0})*</p>\s*)+$~u', '', $body);
        $card = $post ? view('emails.article', ['post' => $post])->render() : '';
        $body = str_contains($body, '[article]')
            ? str_replace('[article]', $card, preg_replace('~<p>\s*\[article\]\s*</p>~', '[article]', $body))
            : $body.($campaign->post ? $card : '');

        $html = view('emails.newsletter', ['campaign' => $campaign, 'person' => $person, 'body' => $body, 'send' => $send])->render();
        $html = preg_replace('~(href|src)="/(?!/)~', '$1="'.url('/').'/', $html);

        // Links are counted, except the one to leave the list.
        return ! $send ? $html : preg_replace_callback('~href="(https?://[^"]+)"~', function ($found) use ($send) {
            $to = html_entity_decode($found[1], ENT_QUOTES);

            return str_contains($to, '/newsletter/') ? $found[0]
                : 'href="'.e(route('newsletter.click', ['send' => $send, 'to' => $to, 'key' => self::key($send->token, $to)])).'"';
        }, $html);
    }

    /** Only links that were really in the email may be opened through this site. */
    public static function key(string $token, string $to): string
    {
        return substr(hash_hmac('sha256', $token.'|'.$to, (string) config('app.key')), 0, 24);
    }

    private static function name(string $text, Subscriber $person, bool $html = false): string
    {
        return str_replace('{first_name}', $html ? e($person->first_name) : $person->first_name, $text);
    }

    private static function plain(string $html): string
    {
        $html = preg_replace(['~<(style|head)\b.*?</\1>~s', '~<a [^>]*href="([^"]+)"[^>]*>(.*?)</a>~s', '~</(p|h1|h2|h3|li|tr|div)>|<br ?/?>~'], ['', '$2 ($1)', "\n"], $html);

        return trim(preg_replace(['/[ \t]+/', '/\n\s*\n\s*/'], [' ', "\n\n"], html_entity_decode(strip_tags($html), ENT_QUOTES)));
    }
}
