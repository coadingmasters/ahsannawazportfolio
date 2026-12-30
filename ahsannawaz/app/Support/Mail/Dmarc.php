<?php

namespace App\Support\Mail;

/** Finds and reads the DMARC line of a domain, by the rules of RFC 9989 of 2026, which replaced RFC 7489. */
class Dmarc
{
    private const WEAKER = ['reject' => 'quarantine', 'quarantine' => 'none', 'none' => 'none'];

    public const RANK = ['none' => 0, 'quarantine' => 1, 'reject' => 2];

    /** False when the DNS gave no answer. */
    public bool $known = true;

    /** The domain whose line counts, or nothing. It can be the domain above. */
    public ?string $from = null;

    public ?string $record = null;

    /** @var array<string, string> */
    public array $tags = [];

    /** @var list<string> the lines at the domain itself when there is more than one */
    public array $double = [];

    /** A text at the right place that is not a valid DMARC line. */
    public ?string $wrong = null;

    /** A line at a wrong place: the name where it was found. */
    public ?string $lost = null;

    /** @var list<string> */
    public array $faults = [];

    /** The company domain, found the way mail services do it. */
    public string $organization;

    public function __construct(private Dns $dns, public string $domain)
    {
        $this->organization = $domain;
        $names = self::walk($domain);
        $dns->load(array_map(fn ($n) => ["_dmarc.{$n}", 'TXT'], $names));
        $found = [];

        foreach ($names as $i => $name) {
            $answer = $dns->ask("_dmarc.{$name}");
            if ($answer['code'] === null && $i === 0) {
                $this->known = false;
            }
            $lines = array_values(array_filter($answer['data'], [self::class, 'valid']));
            if ($i === 0) {
                count($lines) > 1 && $this->double = $lines;
                $lines || $this->wrong = $answer['data'][0] ?? null;
            }
            // Two lines at one name count as none.
            if (count($lines) !== 1) {
                continue;
            }
            $tags = self::read($lines[0]);
            $found[$name] = [$lines[0], $tags];
            if (in_array(strtolower($tags['psd'] ?? 'u'), ['n', 'y'], true)) {
                break;
            }
        }

        $this->organization = $this->owner($found) ?? $domain;
        $ending = array_find_key($found, fn ($f, $name) => $this->isEnding($name, $f[1]));
        foreach ([$domain, $this->organization, $ending] as $name) {
            if ($name !== null && isset($found[$name])) {
                [$this->record, $this->tags] = $found[$name];
                $this->from = $name;
                $this->check();
                break;
            }
        }

        if (! $found) {
            // Two usual mistakes: the host panel added the domain a second time, or the line stands at the domain itself.
            foreach (["_dmarc.{$domain}.{$domain}", $domain] as $name) {
                if (array_filter($dns->ask($name)['data'], [self::class, 'valid'])) {
                    $this->lost = $name;
                    break;
                }
            }
        }
    }

    /** What this domain asks mail services to do with fakes of its own name, after the test mode. */
    public function policy(): ?string
    {
        if (! $this->record || $this->ignored()) {
            return null;
        }

        return $this->soften($this->from === $this->domain ? $this->word('p') : ($this->word('sp') ?? $this->word('p')));
    }

    /** The same for names below this domain, for existing ones or for invented ones like "billing.example.com". */
    public function below(bool $exists = false): ?string
    {
        if (! $this->record || $this->ignored()) {
            return null;
        }
        $sp = $this->word('sp') ?? $this->word('p');

        return $this->soften($exists ? $sp : ($this->word('np') ?? $sp));
    }

    /** @return list<string> the mailboxes and services that get the reports */
    public function reports(): array
    {
        return self::mails($this->tags['rua'] ?? '');
    }

    /** Report addresses at another company need a yes from there. @return list<string> the domains that did not say yes */
    public function refused(): array
    {
        $away = [];
        foreach ($this->reports() as $mail) {
            $host = substr(strrchr($mail, '@'), 1);
            $two = fn ($name) => implode('.', array_slice(explode('.', $name), -2));
            $two($host) === $two((string) $this->from) || $away[$host] = ["{$this->from}._report._dmarc.{$host}", 'TXT'];
        }
        $this->dns->load(array_values($away));

        return array_keys(array_filter($away, function ($question) {
            $answer = $this->dns->ask(...$question);

            return $answer['code'] !== null && ! array_filter($answer['data'], [self::class, 'valid']);
        }));
    }

    /** The line with some tags changed. Old tags that nobody reads any more fall out, all others stay. */
    public function with(array $new): string
    {
        $tags = array_diff_key($this->tags, array_flip(['v', 'pct', 'rf', 'ri', 't']));
        $tags = array_filter([...['p' => null], ...$tags, ...$new], fn ($v) => $v !== null && $v !== '');

        return 'v=DMARC1; '.implode('; ', array_map(fn ($k, $v) => "{$k}={$v}", array_keys($tags), $tags));
    }

    /** The names to ask, from the domain up to its ending, never more than eight. @return list<string> */
    public static function walk(string $domain): array
    {
        $parts = explode('.', $domain);
        $names = [$domain];
        $parts = array_slice($parts, count($parts) >= 8 ? -7 : 1);
        while ($parts) {
            $names[] = implode('.', $parts);
            array_shift($parts);
        }

        return $names;
    }

    public static function valid(string $text): bool
    {
        return preg_match('/^\s*v\s*=\s*DMARC1\s*(?:;|$)/', $text) === 1;
    }

    /** @return array<string, string> */
    public static function read(string $line): array
    {
        $tags = [];
        foreach (explode(';', $line) as $part) {
            if (str_contains($part, '=')) {
                [$name, $value] = array_map('trim', explode('=', $part, 2));
                $tags[strtolower($name)] ??= $value;
            }
        }

        return $tags;
    }

    private static function mails(string $list): array
    {
        $mails = [];
        foreach (explode(',', $list) as $one) {
            $mail = preg_replace('/!\d+[kmgt]?$/i', '', rawurldecode(preg_replace('/^\s*mailto:/i', '', trim($one), 1, $yes)));
            if ($yes && filter_var($mail, FILTER_VALIDATE_EMAIL)) {
                $mails[] = strtolower($mail);
            }
        }

        return $mails;
    }

    /** A line without a right policy and without a report address counts as no line. */
    private function ignored(): bool
    {
        return $this->badPolicy() && ! $this->reports();
    }

    private function badPolicy(): bool
    {
        return $this->word('p') === null || (isset($this->tags['sp']) && $this->word('sp') === null) || (isset($this->tags['np']) && $this->word('np') === null);
    }

    private function word(string $tag): ?string
    {
        $word = strtolower($this->tags[$tag] ?? '');

        return isset(self::RANK[$word]) ? $word : null;
    }

    private function soften(?string $policy): string
    {
        // A wrong policy with a report address counts as "none".
        $policy = $this->badPolicy() ? 'none' : ($policy ?? 'none');

        return strtolower($this->tags['t'] ?? 'n') === 'y' ? self::WEAKER[$policy] : $policy;
    }

    private function check(): void
    {
        foreach (['p', 'sp', 'np'] as $tag) {
            if (isset($this->tags[$tag]) && $this->word($tag) === null) {
                $this->faults[] = "{$tag}={$this->tags[$tag]} is not allowed. Only none, quarantine and reject are.";
            }
        }
        isset($this->tags['p']) || $this->faults[] = 'The policy p= is missing.';
        if (isset($this->tags['rua']) && ! $this->reports()) {
            $this->faults[] = 'The report address after rua= is not valid. It has to look like mailto:name@example.com.';
        }
    }

    /** @param array<string, array{0: string, 1: array}> $found from the longest name to the shortest */
    private function owner(array $found): ?string
    {
        foreach ($found as $name => [, $tags]) {
            if (strtolower($tags['psd'] ?? 'u') === 'n') {
                return $name;
            }
            if ($name !== $this->domain && $this->isEnding($name, $tags)) {
                // The company is one step below an ending like "com".
                return implode('.', array_slice(explode('.', $this->domain), -substr_count($name, '.') - 2));
            }
        }

        return array_key_last($found);
    }

    private function isEnding(string $name, array $tags): bool
    {
        return strtolower($tags['psd'] ?? 'u') === 'y' || ! str_contains($name, '.');
    }
}
