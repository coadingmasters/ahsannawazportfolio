<?php

namespace App\Support;

use App\Models\Meeting;
use App\Models\Setting;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/** The free calls: which times are free, how one is taken, and the emails around it. */
class Booking
{
    public const KEY = 'booking';

    public static function settings(): array
    {
        return (json_decode((string) Setting::get(self::KEY), true) ?: []) + config('booking.defaults');
    }

    /** Open at every hour of every day? */
    public static function always(): bool
    {
        $set = self::settings();

        return $set['on'] && collect(range(1, 7))->every(fn ($day) => isset($set['days'][$day]) && $set['days'][$day][0] === $set['days'][$day][1]);
    }

    /** Where the emails for the owner go. */
    public static function owner(): string
    {
        return self::settings()['notify'] ?: config('legal.email');
    }

    /* ── Times ── */

    /** @return Collection<int, int> the free starts as unix times */
    public static function free(?Meeting $except = null): Collection
    {
        $set = self::settings();
        if (! $set['on']) {
            return collect();
        }

        $first = CarbonImmutable::now()->addHours($set['notice']);
        $today = CarbonImmutable::now(config('booking.zone'))->startOfDay();
        $busy = self::busy($except);
        $step = min(30, $set['minutes']);
        $free = collect();

        for ($i = 0; $i <= $set['ahead']; $i++) {
            $day = $today->addDays($i);
            $hours = $set['days'][$day->isoWeekday()] ?? null;
            if (! $hours || in_array($day->toDateString(), $set['off'], true)) {
                continue;
            }
            $end = $day->setTimeFromTimeString($hours[1]);
            $at = $day->setTimeFromTimeString($hours[0]);
            // "20:00 to 02:00" ends on the next day.
            if ($end <= $at) {
                $end = $end->addDay();
            }
            for (; $at->addMinutes($set['minutes']) <= $end; $at = $at->addMinutes($step)) {
                if ($at >= $first && ! self::clash($at->getTimestamp(), $set['minutes'], $busy, $set['gap'])) {
                    $free->push($at->getTimestamp());
                }
            }
        }

        return $free;
    }

    /** The free times of the next days, for the invitation on the other pages. The browser picks those in the daytime of the visitor. @return list<int> */
    public static function next(int $days = 4): array
    {
        return Cache::remember('booking.soon', 60, fn () => self::free()
            ->groupBy(fn ($at) => CarbonImmutable::createFromTimestamp($at, config('booking.zone'))->toDateString())->take($days)->flatten()->values()->all());
    }

    /**
     * The hours of the next open day as people in other places read them, for the page for US clients.
     *
     * @param  array<string, string>  $places  name of the place => time zone
     * @return array{day: string, places: array<string, array{zone: string, text: string, parts: list<array{0: float, 1: float}>}>}|null
     */
    public static function abroad(array $places): ?array
    {
        $set = self::settings();
        $today = CarbonImmutable::now(config('booking.zone'))->startOfDay();
        $day = $set['on'] ? collect(range(1, 14))->map(fn ($i) => $today->addDays($i))
            ->first(fn ($d) => isset($set['days'][$d->isoWeekday()]) && ! in_array($d->toDateString(), $set['off'], true)) : null;
        if (! $day) {
            return null;
        }
        [$from, $to] = array_map(fn ($time) => $day->setTimeFromTimeString($time), $set['days'][$day->isoWeekday()]);
        $to = $to <= $from ? $to->addDay() : $to;
        $say = fn (CarbonImmutable $t) => $t->format($t->minute ? 'g:i A' : 'g A');

        return ['day' => self::always() ? 'Every day' : $day->format('l'), 'places' => array_map(function ($zone) use ($from, $to, $say) {
            if ($from->addDay()->equalTo($to)) {
                return ['zone' => $zone, 'text' => 'Any hour, day or night', 'parts' => [[0.0, 100.0]]];
            }
            [$a, $b] = [$from->setTimezone($zone), $to->setTimezone($zone)];
            [$x, $y] = array_map(fn ($t) => round(($t->hour * 60 + $t->minute) / 14.4, 2), [$a, $b]);

            // Percent of the day. Hours over midnight are two parts.
            return ['zone' => $zone, 'text' => $say($a).' – '.$say($b), 'parts' => $x < $y ? [[$x, $y]] : array_values(array_filter([[$x, 100.0], [0.0, $y]], fn ($p) => $p[1] > $p[0]))];
        }, $places)];
    }

    /** @return Collection<int, array{0: int, 1: int}> start and end of the booked calls */
    private static function busy(?Meeting $except): Collection
    {
        return Meeting::booked()->where('starts_at', '>', now()->subHours(3))->when($except, fn ($q) => $q->whereKeyNot($except->id))
            ->get(['starts_at', 'minutes'])->map(fn ($m) => [$m->starts_at->getTimestamp(), $m->ends_at->getTimestamp()]);
    }

    private static function clash(int $start, int $minutes, Collection $busy, int $gap): bool
    {
        return $busy->contains(fn ($b) => $start < $b[1] + $gap * 60 && $start + $minutes * 60 + $gap * 60 > $b[0]);
    }

    /**
     * Saves a new or a moved call. Only one person at a time gets in here, and the
     * database refuses the same start twice, so a time is never given away twice.
     * The owner may use any time that does not touch another call.
     */
    public static function take(Meeting $meeting, int $start, bool $owner = false): bool
    {
        return Cache::lock('booking', 10)->block(6, function () use ($meeting, $start, $owner) {
            $except = $meeting->exists ? $meeting : null;
            $minutes = $meeting->minutes ?: self::settings()['minutes'];
            $ok = $owner ? ! self::clash($start, $minutes, self::busy($except), 0) : self::free($except)->contains($start);
            if (! $ok) {
                return false;
            }
            try {
                return $meeting->fill(['starts_at' => CarbonImmutable::createFromTimestampUTC($start), 'minutes' => $minutes, 'reminded_at' => null])->save();
            } catch (UniqueConstraintViolationException) {
                return false;
            }
        });
    }

    /* ── Calendars ── */

    public static function google(Meeting $m): string
    {
        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE', 'text' => 'Call with Ahsan Nawaz', 'dates' => $m->starts_at->utc()->format('Ymd\THis\Z').'/'.$m->ends_at->utc()->format('Ymd\THis\Z'),
            'details' => self::about($m), 'location' => self::settings()['link'] ?: 'Google Meet',
        ]);
    }

    public static function ics(Meeting $m): string
    {
        $text = fn (string $s) => str_replace(["\\", ';', ',', "\n"], ['\\\\', '\;', '\,', '\n'], $s);
        $time = fn ($at) => $at->copy()->utc()->format('Ymd\THis\Z');
        $lines = [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Ahsan Nawaz//Booking//EN', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH', 'BEGIN:VEVENT',
            'UID:'.substr($m->token, 0, 20).'@'.parse_url(config('app.url'), PHP_URL_HOST), 'SEQUENCE:'.$m->moves, 'DTSTAMP:'.$time(now()), 'DTSTART:'.$time($m->starts_at), 'DTEND:'.$time($m->ends_at),
            'SUMMARY:Call with Ahsan Nawaz', 'DESCRIPTION:'.$text(self::about($m)), 'LOCATION:'.$text(self::settings()['link'] ?: 'Google Meet'),
            'BEGIN:VALARM', 'ACTION:DISPLAY', 'DESCRIPTION:Call with Ahsan Nawaz', 'TRIGGER:-PT30M', 'END:VALARM', 'END:VEVENT', 'END:VCALENDAR',
        ];

        // A line may be 75 bytes long, the rest goes on the next line after a space.
        return implode("\r\n", array_map(fn ($l) => implode("\r\n ", mb_str_split($l, 60)), $lines))."\r\n";
    }

    private static function about(Meeting $m): string
    {
        $link = self::settings()['link'];

        return "{$m->topic_name}, {$m->minutes} minutes.\n".($link ? "Join: {$link}\n" : '').'Change or cancel: '.route('call', $m);
    }

    /* ── Emails, sent after the page has answered ── */

    /** $what: booked, moved, cancelled. $by: visitor or owner. */
    public static function tell(Meeting $m, string $what, string $by = 'visitor', ?string $say = null): void
    {
        if ($by === 'visitor') {
            Alerts::later('call', ['booked' => 'New call booked', 'moved' => 'A call has a new time', 'cancelled' => 'A call is cancelled'][$what], $m->at(config('booking.zone'))->format('D, M j, g:i A').', '.$m->topic_name, route('admin.meetings.index', [], false), $m->name);
        }
        defer(function () use ($m, $what, $by, $say) {
            self::toVisitor($m, $what, $by, $say);
            if ($by === 'visitor') {
                self::toOwner($m, $what);
            }
        });
    }

    private static function toVisitor(Meeting $m, string $what, string $by = 'visitor', ?string $say = null): bool
    {
        $link = self::settings()['link'];
        [$subject, $title, $text] = match ($what) {
            'booked' => ['Your call is booked', 'Your call is booked', "Hello {$m->first_name}, thank you. I look forward to talking about your project."],
            'moved' => ['Your call has a new time', 'Your call has a new time', $by === 'owner' ? "Hello {$m->first_name}, I had to move our call. If the new time does not suit you, please choose another one." : "Hello {$m->first_name}, your call is moved. Here is the new time."],
            'cancelled' => ['Your call is cancelled', 'Your call is cancelled', $by === 'owner' ? "Hello {$m->first_name}, I am sorry, I had to cancel our call. Please choose another time that suits you." : "Hello {$m->first_name}, your call is cancelled. You can book a new one at any time."],
            'soon' => ['Our call starts soon', 'Our call starts soon', "Hello {$m->first_name}, a short reminder. We talk today."],
        };
        $off = $what === 'cancelled';

        return Newsletter::letter($m->email, $subject.': '.$m->at()->format('D, M j, g:i A'), view('emails.note', [
            'title' => $title, 'text' => $text, 'quote' => $say,
            'rows' => ['Day' => $m->at()->format('l, F j, Y'), 'Time' => $m->at()->format('g:i A').' ('.Meeting::place($m->zone).')', 'Length' => "{$m->minutes} minutes", 'About' => $m->topic_name] + ($off ? [] : ['Place' => $link ?: 'Google Meet. I send you the link before the call.']),
            'button' => $off ? ['Choose a New Time', route('book')] : ($what === 'soon' && $link ? ['Join the Call', $link] : ['See or Change My Call', route('call', $m)]),
            'foot' => $off ? null : 'You cannot come? Please move or cancel the call with the button, so somebody else can take the time.',
        ])->render(), [self::owner(), 'Ahsan Nawaz'], $off ? null : self::ics($m));
    }

    private static function toOwner(Meeting $m, string $what): bool
    {
        $at = $m->at(config('booking.zone'));
        $title = ['booked' => 'New call', 'moved' => 'Call moved', 'cancelled' => 'Call cancelled'][$what];

        return Newsletter::letter(self::owner(), "{$title}: ".Str::squish($m->name).', '.$at->format('D, M j, g:i A'), view('emails.note', [
            'title' => $title, 'text' => $what === 'cancelled' ? "{$m->name} cancelled the call. The time is free again." : "{$m->name} wants to talk about: {$m->topic_name}.", 'quote' => $m->note,
            'rows' => ['Your time' => $at->format('l, F j, Y, g:i A'), 'Their time' => $m->at()->format('D, M j, g:i A').' ('.Meeting::place($m->zone).')', 'Length' => "{$m->minutes} minutes", 'Name' => $m->name, 'Email' => $m->email],
            'button' => ['Open Meetings', route('admin.meetings.index')],
            'foot' => self::settings()['link'] || $what === 'cancelled' ? null : 'No Google Meet link is saved yet. Please add it under Meetings, or send it to this person before the call.',
        ])->render(), [$m->email, $m->name]);
    }

    /** Emails that are due: one reminder in the last hour before a call. */
    public static function remind(): int
    {
        if (! Newsletter::ready()) {
            return 0;
        }

        return Meeting::booked()->whereNull('reminded_at')->whereBetween('starts_at', [now(), now()->addMinutes(70)])
            // Somebody who booked a moment ago needs no reminder.
            ->where('updated_at', '<', now()->subHours(2))->get()
            ->filter(fn (Meeting $m) => Meeting::whereKey($m->id)->whereNull('reminded_at')->toBase()->update(['reminded_at' => now()]) && self::toVisitor($m, 'soon'))->count();
    }

    /** After a visit to the website: looks once in some minutes if a reminder is due. */
    public static function nudge(): void
    {
        if (Cache::add('booking:look', 1, 240)) {
            defer(fn () => self::remind());
        }
    }
}
