<?php

namespace App\Support\Mail;

use Illuminate\Support\Str;

/**
 * The free email check: can a stranger send emails in the name of a domain, and what has to change?
 * It asks only public DNS. It sends no email and opens no connection to the domain.
 */
class MailCheck
{
    private Dns $dns;

    private Spf $spf;

    private Dmarc $dmarc;

    private Dkim $dkim;

    /** The domain that owns the DNS lines, for "mail.example.com" it is "example.com". */
    private string $zone;

    /** @var list<string> */
    private array $servers = [];

    /** @var list<string> the mail servers of the domain. "" alone means: gets no email on purpose. */
    private array $mx = [];

    /** This domain does not send emails, by its own words or because nothing is there. */
    private bool $quiet = false;

    private function __construct(private string $domain, private ?string $selector)
    {
        $this->dns = new Dns;
    }

    /** Makes a clean domain out of what people type: an address of a page, an email address, big letters. */
    public static function clean(string $text): ?string
    {
        $text = mb_strtolower(trim(mb_substr($text, 0, 300)));
        $text = preg_replace(['~^[a-z][a-z0-9+.-]*://~', '~^mailto:~', '~[/?#].*$~s', '~^.*@~', '~:\d+$~', '~^www\.~'], '', $text);
        $text = trim($text, " \t\n\r.<>\"'");
        $text = preg_match('/[^\x20-\x7e]/', $text) ? (string) idn_to_ascii($text, IDNA_NONTRANSITIONAL_TO_ASCII, INTL_IDNA_VARIANT_UTS46) : $text;

        $right = strlen($text) <= 230 && preg_match('/^(?:[a-z0-9_](?:[a-z0-9_-]{0,61}[a-z0-9])?\.)+(?:[a-z]{2,63}|xn--[a-z0-9-]{2,59})$/D', $text);

        return $right && ! preg_match('/(?:^|\.)(?:local|localhost|internal|intranet|lan|home|corp|test|example|invalid|onion|arpa)$/', $text) ? $text : null;
    }

    /** @return array<string, mixed> everything the page shows, or ['error' => what went wrong] */
    public static function run(string $domain, ?string $selector = null): array
    {
        return (new self($domain, $selector))->report();
    }

    private function report(): array
    {
        $d = $this->domain;
        $up = array_filter(Dmarc::walk($d), fn ($n) => str_contains($n, '.'));
        $this->dns->load([
            [$d, 'TXT'], [$d, 'MX'], [$d, 'A'], ...array_map(fn ($n) => [$n, 'NS'], $up), ...array_map(fn ($n) => ["_dmarc.{$n}", 'TXT'], Dmarc::walk($d)),
            ...Dkim::first($d), ["_mta-sts.{$d}", 'TXT'], ["_smtp._tls.{$d}", 'TXT'], ["default._bimi.{$d}", 'TXT'],
        ]);

        $text = $this->dns->ask($d);
        if ($text['code'] === 3) {
            return ['error' => 'missing', 'domain' => $d];
        }
        if ($text['code'] === null) {
            return ['error' => 'silent', 'domain' => $d];
        }

        $names = array_values(array_unique(array_filter([$this->selector, ...config('mailcheck.selectors')])));
        $lines = Spf::lines($text['data']);
        $mail = $this->dns->ask($d, 'MX');
        $this->mx = array_values(array_unique(array_map(fn ($line) => trim((string) preg_replace('/^\d+\s*/', '', $line), '.'), $mail['data'])));
        $this->dns->load([
            ...($this->dns->ask("_domainkey.{$d}")['code'] === 3 ? [] : array_map(fn ($n) => ["{$n}._domainkey.{$d}", 'TXT'], $names)),
            ...(count($lines) === 1 ? Spf::next($lines[0], $d) : []),
            ...array_map(fn ($host) => [$host, 'A'], array_slice(array_filter($this->mx), 0, 6)),
        ]);

        $this->spf = new Spf($this->dns, $d);
        $this->dmarc = new Dmarc($this->dns, $d);
        $this->dkim = new Dkim($this->dns, $d, $names);
        $this->zone = array_find($up, fn ($n) => $this->dns->ask($n, 'NS')['data'] !== []) ?? $d;
        $this->servers = $this->dns->ask($this->zone, 'NS')['data'];
        $this->quiet = $this->spf->nobody() || ($mail['code'] !== null && ! array_filter($this->mx) && ! $this->spf->records && ! in_array($this->dkim->found, ['yes', 'some'], true));

        $items = [$this->dmarcItem(), $this->spfItem(), $this->dkimItem(), $this->reportItem(), $this->belowItem(), $this->inboxItem($mail['code'] !== null)];
        $steps = $this->steps();

        return [
            'domain' => $d,
            'shown' => str_contains($d, 'xn--') ? (idn_to_utf8($d, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46) ?: $d) : $d,
            'zone' => $this->zone,
            'free' => in_array($d, config('mailcheck.free'), true),
            'quiet' => $this->quiet,
            'at' => now()->toIso8601String(),
            'verdict' => $this->verdict(),
            'items' => $items,
            'good' => count(array_filter($items, fn ($i) => $i['state'] === 'good')),
            'senders' => $this->senders(),
            'steps' => $steps,
            'host' => self::names($this->servers, 'hosts')[0] ?? null,
            'servers' => array_slice($this->servers, 0, 4),
            'ready' => $this->ready(),
            'extras' => $this->extras(),
            'tree' => $this->spf->tree,
            'lookups' => $this->spf->lookups,
            'raw' => $this->raw(),
        ];
    }

    /** The one answer everybody wants first. */
    private function verdict(): array
    {
        $policy = $this->dmarc->policy();
        $below = $this->dmarc->below();
        // A fake from anywhere passes SPF, and with it DMARC, however strict it is.
        $lane = fn (?string $p, bool $open = false) => $open ? 'inbox' : ['reject' => 'refused', 'quarantine' => 'spam'][$p] ?? 'inbox';
        $lanes = [$lane($policy, (bool) $this->spf->open), $lane($below)];

        [$state, $title, $text] = match (true) {
            ! $this->dmarc->known => ['unknown', 'I cannot say it right now.', 'The DNS servers of this domain did not answer the question about DMARC. Please try again in a few minutes.'],
            (bool) $this->spf->open => ['open', 'Yes. Strangers can use your name.', "Your SPF line lets every server in the world pass, because of {$this->spf->open}. With that even a strict DMARC line cannot stop a fake."],
            $policy === null => ['open', 'Yes. Strangers can use your name.', 'There is no working DMARC line. So mail services do not know what to do with an email that only pretends to come from you.'],
            $policy === 'none' => ['open', 'Yes. Strangers can use your name.', 'Your DMARC line is there, but it only watches. It asks mail services to treat a fake like any other email.'],
            $below === 'none' => ['half', 'Your name is safe. Names below it are not.', "Fakes of {$this->domain} are covered. But a stranger can still write from an invented name like billing.{$this->domain}."],
            $policy === 'quarantine' => ['half', 'Mostly not. Fakes should land in spam.', 'Your DMARC line asks mail services to put fakes into the spam folder. For many companies that is a good place to stay. The strongest rule would be to refuse them.'],
            $below !== 'reject' => ['half', 'Mostly not. One small gap is left.', 'Fakes of your exact name should be refused. Fakes from invented names below it should only land in spam.'],
            default => ['safe', 'No. Fakes should be refused.', 'Your DMARC line asks mail services not to accept an email that only pretends to come from you. That is the strongest protection.'],
        };

        return compact('state', 'title', 'text', 'lanes');
    }

    private function dmarcItem(): array
    {
        $m = $this->dmarc;
        $policy = $m->policy();
        $notes = $m->faults;
        if ($m->from && $m->from !== $this->domain) {
            $notes[] = "The line comes from {$m->from}. It also counts for {$this->domain}.";
        }
        if (strtolower($m->tags['t'] ?? '') === 'y') {
            $notes[] = 'The test mode t=y is on, so mail services use a rule that is one step weaker.';
        }
        if ($policy === 'reject' && ! $this->quiet && $this->dkim->found === 'no') {
            $notes[] = 'You ask to refuse fakes, but I see no DKIM key. Then your own emails can get lost when somebody forwards them. The standard asks for DKIM here.';
        }
        $part = isset($m->tags['pct']) && (int) $m->tags['pct'] < 100;
        if ($part) {
            $notes[] = "pct={$m->tags['pct']} asks for only a part of the fakes. The new standard has dropped this word, so some services follow it and others do not.";
        }

        return $this->item('dmarc', 'DMARC', 'What to do with fakes', ...match (true) {
            ! $m->known => ['unknown', 'No answer right now', 'Please try again in a few minutes.'],
            (bool) $m->double => ['bad', count($m->double).' lines, only one is allowed', 'Mail services see more than one DMARC line and then ignore all of them.'],
            $m->lost !== null => ['bad', 'The line is at the wrong place', "I found it at {$m->lost}. Mail services look only at _dmarc.{$this->domain}."],
            $m->record === null && $m->wrong !== null => ['bad', 'The line is not valid', 'There is a text at the right place, but it does not start with v=DMARC1; so nobody reads it.'],
            $m->record === null => ['bad', 'Missing', 'Nobody tells mail services what to do with a fake email from you.'],
            $policy === null => ['bad', 'The line does not work', 'It has no valid rule, so mail services act as if it was not there.'],
            $policy === 'none' => ['better', 'Only watching', 'The rule is "none". That is right for the first weeks, but it stops nobody.'],
            $policy === 'quarantine' => [$part ? 'better' : 'good', 'Fakes to spam', 'The rule is "quarantine". Good. "reject" would be the strongest one.'],
            default => [$part ? 'better' : 'good', 'Fakes refused', 'The rule is "reject", the strongest one there is.'],
        }, notes: $notes);
    }

    private function spfItem(): array
    {
        $s = $this->spf;
        $notes = array_slice($s->faults, 0, 6);
        if ($s->works() && ! $s->nobody()) {
            $s->lookups > 8 && $notes[] = "{$s->lookups} of 10 DNS lookups are used. One more service can break the line.";
            $s->ptr && $notes[] = 'The word "ptr" is in the line. The standard says: do not use it any more.';
        }
        $sum = $s->addresses();
        $who = $this->senders();

        return $this->item('spf', 'SPF', 'Who may send for you', ...match (true) {
            ! $s->known => ['unknown', 'No answer right now', 'Please try again in a few minutes.'],
            ! $s->records && $this->quiet => ['better', 'Missing', 'You do not seem to send emails from here. One line can say that to everybody.'],
            ! $s->records => ['bad', 'Missing', 'There is no list of the servers that may send for you.'],
            (bool) $s->open => ['bad', 'Open for everybody', "Because of {$s->open} every server in the world is on your list."],
            $s->broken() => ['bad', 'Broken', 'The line is there, but mail services cannot use it.'],
            $s->nobody() => ['good', 'Nobody may send', 'Right for a domain that never sends an email.'],
            $s->end === '?' => ['better', 'The end is missing', 'The list is fine, but it does not say what happens to everybody else. It should end with ~all or -all.'],
            default => [$s->ptr ? 'better' : 'good', 'The list works', ($who ? 'On your list: '.Str::limit(implode(', ', $who), 150).'. ' : '').($sum ? 'About '.number_format($sum).' internet addresses may send for you. ' : '')."It uses {$s->lookups} of 10 DNS lookups."],
        }, notes: $notes);
    }

    private function dkimItem(): array
    {
        $k = $this->dkim;
        $good = $k->good();
        $notes = [];
        foreach (array_slice($k->keys, 0, 12, true) as $name => $key) {
            $notes[] = "{$name}: ".match ($key['state']) {
                'good' => $key['type'] === 'rsa' ? "works, {$key['bits']} bit" : 'works, Ed25519',
                'short' => "works, {$key['bits']} bit. Google advises 2048",
                'weak' => "only {$key['bits']} bit. Gmail needs 1024 or more",
                'off' => 'switched off, its key is empty',
                'nowhere' => "points to {$key['alias']}, and no key is there",
                default => 'cannot be read, the key is damaged',
            };
        }
        $wanted = $this->selector && ! isset($k->keys[$this->selector]) ? " There is no key named \"{$this->selector}\"." : '';
        $bad = array_column($k->keys, 'state');

        return $this->item('dkim', 'DKIM', 'The signature on your emails', ...match (true) {
            (bool) $good => ['good', count($good) === 1 ? 'A key is there' : count($good).' keys are there', 'Your mail service can sign your emails, so nobody can change them on the way. If it really signs, only a real email shows: use the second check below.'],
            $this->quiet => ['good', 'Not needed', 'This domain does not send emails.'],
            in_array('nowhere', $bad, true) => ['bad', 'Half switched on', 'Your line points to a key that does not exist. Finish the setup at your mail service.'],
            in_array('weak', $bad, true) || in_array('bad', $bad, true) => ['bad', 'The key does not work', 'Make a new key with 2048 bit at your mail service.'],
            $k->found === 'some' => ['unknown', 'Probably there', 'DNS shows that a key exists, but not its name. Paste a real email in the second check below, then you know it.'.$wanted],
            $k->found === 'no' => ['bad', 'Missing', 'There is no key at all. Your emails are not signed in your name.'],
            default => ['unknown', 'Not found under the usual names', 'I asked for '.count(config('mailcheck.selectors')).' usual names. A key can have any name, so it may still be there. Paste a real email in the second check below, then you know it.'.$wanted],
        }, notes: $notes);
    }

    private function reportItem(): array
    {
        $to = $this->dmarc->reports();
        $refused = $to ? $this->dmarc->refused() : [];

        return $this->item('reports', 'Reports', 'Who tells you about fakes', ...match (true) {
            ! $this->dmarc->known => ['unknown', 'No answer right now', 'Please try again in a few minutes.'],
            ! $to => [$this->quiet ? 'good' : 'better', $this->quiet ? 'Not needed' : 'Nobody tells you', $this->quiet ? 'A domain without email can live without reports.' : 'Mail services would send you a free report about every server that uses your name. You only have to name an address.'],
            (bool) $refused => ['better', 'Reports may get lost', 'They go to '.implode(', ', $refused).', but that domain does not say in its DNS that it wants them.'],
            default => ['good', 'Reports are on', 'They go to '.implode(', ', array_slice($to, 0, 3)).'.'],
        });
    }

    private function belowItem(): array
    {
        $new = $this->dmarc->below();
        $old = $this->dmarc->below(true);
        $weak = Dmarc::RANK[$new ?? 'none'] < Dmarc::RANK[$old ?? 'none'] ? $new : $old;

        return $this->item('below', 'Names below', "Like billing.{$this->domain}", ...match (true) {
            ! $this->dmarc->known => ['unknown', 'No answer right now', 'Please try again in a few minutes.'],
            $new === null => ['bad', 'Open', 'A stranger can invent a name below yours, and no rule stops it.'],
            $weak === 'none' => ['better', 'Only watching', 'A stranger can invent a name below yours. The rule for these names only watches.'],
            default => ['good', 'Covered', $weak === 'reject' ? 'Fakes from names below yours should be refused too.' : 'Fakes from names below yours should land in spam.'],
        });
    }

    private function inboxItem(bool $known): array
    {
        $hosts = array_values(array_filter($this->mx));
        $gone = array_values(array_filter(array_slice($hosts, 0, 6), fn ($h) => $this->dns->ask($h, 'A')['code'] === 3));
        $names = self::names($hosts, 'inboxes');

        return $this->item('inbox', 'Inbox', 'Where your emails arrive', ...match (true) {
            ! $known => ['unknown', 'No answer right now', 'Please try again in a few minutes.'],
            $this->mx === [''] => ['good', 'Gets no email, on purpose', 'The domain says clearly that it has no mailbox.'],
            ! $hosts => [$this->quiet ? 'good' : 'better', 'No mailbox', $this->quiet ? 'Fine for a domain without email.' : 'You send from this domain, but answers have no place to arrive.'],
            count($gone) === count($hosts) => ['bad', 'Points to nowhere', "The mail server {$gone[0]} does not exist. Emails to you cannot arrive."],
            default => ['good', $names ? 'At '.implode(' and ', array_slice($names, 0, 2)) : 'A mail server is there', $gone ? "One of the servers, {$gone[0]}, does not exist." : 'Emails to you have a place to arrive.'],
        });
    }

    private function item(string $key, string $name, string $about, string $state, string $head, string $text, array $notes = []): array
    {
        return compact('key', 'name', 'about', 'state', 'head', 'text') + ['notes' => array_map(fn ($n) => Str::limit($n, 220), $notes)];
    }

    /** What to do, the most important first, with the exact line for the DNS. */
    private function steps(): array
    {
        $steps = array_values(array_filter([$this->spfStep(), $this->dkimStep(), $this->dmarcStep()]));
        // An open door or no rule at all comes before everything else.
        $first = array_find_key($steps, fn ($s) => $s['first']);
        if ($first) {
            array_unshift($steps, ...array_splice($steps, $first, 1));
        }

        return $steps;
    }

    private function spfStep(): ?array
    {
        $s = $this->spf;
        $line = $s->records[0] ?? '';
        $end = fn (string $text) => preg_match('/[+~?-]?\ball$/i', $text) ? preg_replace('/\s[+?]?all$/i', ' ~all', $text) : trim($text).' ~all';
        $step = fn (string $title, string $why, ?string $value = null, ?string $tool = null, bool $first = false) => $this->step('spf', $title, $why, $this->host($this->domain), $value, $tool, $first);

        if (! $s->known || (! $s->records && $this->dmarc->from !== $this->domain && $this->domain !== $this->zone && ! array_filter($this->mx))) {
            return null;
        }

        return match (true) {
            ! $s->records && $this->quiet => $step('Say that nobody sends for this domain', 'You do not seem to use it for email. This line tells everybody: whoever writes from here is a fake.', 'v=spf1 -all'),
            ! $s->records => $step('Make your list of senders', 'Tick everybody who sends emails for you, then add this line.', $this->guess(), 'spf'),
            count($s->records) > 1 => $step('Make one SPF line out of '.count($s->records), 'Delete all SPF lines and add this one. It holds everything from the old ones.', $this->merged(), null, true),
            $s->open !== null && str_contains(strtolower($line), '+all') || $s->open === '+all' => $step('Close the open door', 'Change the end of your SPF line. Before that, check that every service that sends for you is on the list.', preg_replace('/\s\+?all$/i', ' ~all', trim($line)), null, true),
            $s->open !== null => $step('Close the open door', "This part lets everybody in: {$s->open}. Take out the part that leads there.", null, null, true),
            $s->broken() => $step('Repair your SPF line', $s->lookups > Spf::LIMIT ? 'It needs too many DNS lookups. Take out every service that you do not use any more. The details below show what each part costs.' : 'Mail services cannot read it. '.Str::limit($s->faults[0], 200)),
            $s->end === '?' => $step('Give your SPF line an end', 'Now it says nothing about servers that are not on the list.', $end(trim($line))),
            $s->ptr => $step('Take the old word "ptr" out of your SPF line', 'It is slow, and some mail services ignore it. Name the servers with ip4: or include: instead.', trim(preg_replace('/\s[+~?-]?ptr(?::\S+)?(?=\s|$)/i', '', $line))),
            default => null,
        };
    }

    private function dkimStep(): ?array
    {
        if ($this->dkim->good() || $this->quiet || $this->dkim->found === 'some' || ($this->domain !== $this->zone && ! $this->spf->records)) {
            return null;
        }
        $sure = $this->dkim->found === 'no' || $this->dkim->hurt();
        $guide = array_find(config('mailcheck.dkim'), fn ($g, $name) => in_array($name, [...$this->senders(), ...self::names($this->mx, 'inboxes')], true));

        return $this->step('dkim', $sure ? 'Switch DKIM on' : 'Check if DKIM is on', 'The key for the signature can only come from your mail service. '.($guide[0] ?? 'Look in its settings for "DKIM" or "Authenticate domain". It shows you a line for your DNS.'), null, null, null, false, $guide[1] ?? null);
    }

    private function dmarcStep(): ?array
    {
        $m = $this->dmarc;
        if (! $m->known) {
            return null;
        }
        $policy = $m->policy();
        $below = $m->below();
        $name = $m->from ?? $this->zone;
        $host = $this->host("_dmarc.{$name}");
        $mail = array_filter($this->mx) ? $this->domain : null;
        $rua = $m->tags['rua'] ?? null;
        $mine = $m->reports() ? $rua : ($mail ? "mailto:dmarc@{$mail}" : null);
        $step = fn (string $title, string $why, ?string $value, bool $ask = false, bool $first = false) => $this->step('dmarc', $title, $why, $host, $value, $ask && ! $m->reports() && $mine ? 'dmarc' : null, $first);

        if ($policy === null) {
            $start = 'v=DMARC1; p='.($this->quiet ? 'reject' : 'none').($mine ? "; rua={$mine}" : '');
            $why = match (true) {
                (bool) $m->double => 'Delete all DMARC lines you have now and add only this one.',
                $m->lost !== null => "Delete the line at {$m->lost} and add this one at the right place.",
                $m->record !== null || $m->wrong !== null => 'Put this line in the place of the old one.',
                default => 'This is the first line against fakes.',
            };

            return $step($m->record || $m->wrong || $m->double || $m->lost ? 'Repair your DMARC line' : 'Add a DMARC line', $why.($this->quiet
                ? ' You send no emails from here, so you can ask for "reject" at once.'
                : ' It only watches, so none of your own emails can get lost. Leave it for at least a month. The reports show who sends in your name. Then come back here for the next line.'), $start, true, ! $this->spf->open && ! $this->spf->broken());
        }
        if ($policy === 'none' && ! $m->reports() && ! $this->quiet) {
            return $step('Let mail services tell you who uses your name', 'Name an address for the free reports first. Without them you cannot see if a stricter rule would hit your own emails.', $m->with(['p' => 'none', 'rua' => $mine]), true);
        }
        $new = ['p' => $policy === 'none' && ! $this->quiet ? 'quarantine' : 'reject', 'sp' => null, 'np' => null, 'rua' => $mine];
        if ($policy === 'none') {
            return $step($this->quiet ? 'Ask mail services to refuse fakes' : 'Then move from watching to stopping', $this->quiet ? 'You send no emails from here, so nothing of yours can get lost.'
                : 'Do this after at least a month, when the reports show that all your own emails pass.'.($this->spf->works() && $this->dkim->good() ? '' : ' Finish SPF and DKIM first, or your own emails can land in spam.'), $m->with($new), true);
        }
        if ($policy === 'quarantine' || $below !== 'reject') {
            return $step($policy === 'quarantine' ? 'If you want the strongest rule: refuse fakes' : 'Close the gap for names below yours', $policy === 'quarantine'
                ? 'Only after at least a month without problems in the reports, and only with working DKIM. Do people in your company write to mailing lists? Then stay with quarantine, the standard says so too.'
                : 'The rule for names below yours is weaker than the one for your name. Check first if you send from such names. Then use this line.', $m->with(['p' => 'reject'] + $new), true);
        }

        return $m->reports() || $this->quiet || ! $mine ? null : $step('Let mail services tell you about fakes', 'Your protection is on. With a report address you also see who tries it, and if your own emails have a problem.', $m->with(['rua' => $mine]), true);
    }

    private function step(string $key, string $title, string $why, ?string $host, ?string $value, ?string $tool, bool $first, ?string $link = null): array
    {
        $new = $key === 'spf' ? ! $this->spf->records : ! ($this->dmarc->record || $this->dmarc->wrong || $this->dmarc->double);

        return compact('key', 'title', 'why', 'host', 'value', 'tool', 'first', 'link', 'new');
    }

    /** The name as DNS panels want it: without the domain, and @ for the domain itself. */
    private function host(string $name): string
    {
        return $name === $this->zone ? '@' : Str::beforeLast($name, ".{$this->zone}");
    }

    /** The first idea for a new SPF line: the service that already gets the emails normally also sends them. */
    private function guess(): string
    {
        $parts = array_intersect_key(config('mailcheck.builder'), array_flip(self::names($this->mx, 'inboxes')));

        return implode(' ', ['v=spf1', ...array_values($parts), '~all']);
    }

    /** One line with every part of several lines. */
    private function merged(): string
    {
        $parts = [];
        foreach ($this->spf->records as $line) {
            array_push($parts, ...array_filter(preg_split('/\s+/', trim(substr($line, 6))), fn ($t) => $t !== '' && ! preg_match('/^[+~?-]?all$|^redirect=/i', $t)));
            preg_match('/\sredirect=(\S+)/i', $line, $m) && $parts[] = "include:{$m[1]}";
        }

        return implode(' ', ['v=spf1', ...array_unique($parts), '~all']);
    }

    /** @return list<string> the services on the SPF list, by their real name when I know it */
    private function senders(): array
    {
        $names = [];
        foreach ($this->spf->includes as $include) {
            $names[] = self::names([$include], 'senders')[0] ?? $include;
        }

        return array_values(array_unique($names));
    }

    /** @return list<string> */
    private static function names(array $hosts, string $list): array
    {
        return array_values(array_unique(array_filter(array_map(fn ($host) => array_find(config("mailcheck.{$list}"), fn ($name, $part) => str_contains($host, $part)), $hosts))));
    }

    /** The published rules of the big mail services, as far as DNS can show them. */
    private function ready(): array
    {
        $spf = $this->spf->works() && ! $this->spf->nobody();
        $dkim = $this->dkim->good() ? true : ($this->dkim->found === 'no' || $this->dkim->hurt() ? false : null);
        $all = fn (?bool ...$parts) => in_array(false, $parts, true) ? 'bad' : (in_array(null, $parts, true) ? 'unknown' : 'good');

        return [
            ['Normal sending', 'Gmail and Yahoo want SPF or DKIM from everybody.', $spf || $dkim ? 'good' : ($dkim === null ? 'unknown' : 'bad')],
            ['Many emails', 'For large senders, Gmail, Yahoo and Outlook.com want SPF, DKIM and DMARC. Google and Microsoft draw the line at about 5,000 emails a day.', $all($spf, $dkim, $this->dmarc->known ? $this->dmarc->policy() !== null : null)],
        ];
    }

    /** Good to have, but nobody has to. */
    private function extras(): array
    {
        $has = fn (string $name, string $start) => (bool) array_filter($this->dns->ask("{$name}.{$this->domain}")['data'], fn ($t) => stripos($t, $start) === 0);

        return [
            ['MTA-STS', 'Emails to you travel only over a safe line', $has('_mta-sts', 'v=STSv1')],
            ['TLS reports', 'You hear about it when the safe line fails', $has('_smtp._tls', 'v=TLSRPTv1')],
            ['BIMI', 'Your logo next to your emails, in some inboxes', $has('default._bimi', 'v=BIMI1')],
        ];
    }

    /** What DNS really says, for people who want to see it. */
    private function raw(): array
    {
        $rows = [];
        foreach ($this->spf->records as $line) {
            $rows[] = ['SPF', $this->domain, $line];
        }
        foreach ($this->dmarc->double ?: array_filter([$this->dmarc->record ?? $this->dmarc->wrong]) as $line) {
            $rows[] = ['DMARC', '_dmarc.'.($this->dmarc->from ?? $this->domain), $line];
        }
        foreach (array_slice(array_keys($this->dkim->keys), 0, 6) as $name) {
            $answer = $this->dns->ask("{$name}._domainkey.{$this->domain}");
            $rows[] = ['DKIM', "{$name}._domainkey.{$this->domain}", $answer['data'][0] ?? 'CNAME '.$answer['alias']];
        }
        $this->mx && $rows[] = ['MX', $this->domain, implode(', ', $this->mx) ?: '. (no mailbox)'];

        return $rows;
    }
}
