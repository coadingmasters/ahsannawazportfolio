<?php

namespace App\Support\Mail;

/** Reads the SPF line of a domain with everything it includes, by the rules of RFC 7208. */
class Spf
{
    public const LIMIT = 10;

    /** Never follow more than this, however long the chain is. */
    private const STOP = 45;

    /** @var list<string> all SPF lines at the domain */
    public array $records = [];

    /** False when the DNS gave no answer: then nothing can be said. */
    public bool $known = true;

    /** @var list<string> */
    public array $faults = [];

    /** @var list<array{depth: int, text: string, cost: int, note: string}> */
    public array $tree = [];

    /** @var list<string> the names after include: and redirect= in the line of the domain itself */
    public array $includes = [];

    public int $lookups = 0;

    public int $empty = 0;

    /** What happens to a sender that is not in the list: - fail, ~ soft fail, ? nothing, + everybody passes. */
    public string $end = '?';

    /** Where a line lets every server in the world pass. */
    public ?string $open = null;

    public bool $ptr = false;

    /** @var list<array{0: int, 1: int}> */
    private array $ranges = [];

    private bool $counted = true;

    public function __construct(private Dns $dns, public string $domain)
    {
        $answer = $dns->ask($domain);
        $this->known = $answer['code'] !== null;
        $this->records = self::lines($answer['data']);

        if (count($this->records) > 1) {
            $this->faults[] = 'There are '.count($this->records).' SPF lines. Only one is allowed, so mail services treat all of them as broken.';
        }
        if (count($this->records) === 1) {
            $this->tree[] = ['depth' => 0, 'text' => $domain, 'cost' => 0, 'note' => $this->records[0]];
            $this->walk($domain, $this->records[0], 0, [$domain], true, true);
            if ($this->lookups > self::LIMIT) {
                $this->faults[] = "The line needs {$this->lookups}".($this->counted ? '' : ' or more').' DNS lookups. The limit is 10, after that the check can fail.';
            }
            if ($this->empty > 2) {
                $this->faults[] = "{$this->empty} lookups lead to nothing. More than two can break the check.";
            }
        }
    }

    public function broken(): bool
    {
        return $this->faults !== [];
    }

    public function works(): bool
    {
        return count($this->records) === 1 && ! $this->broken() && ! $this->open;
    }

    /** A line that names nobody: this domain does not send. */
    public function nobody(): bool
    {
        return count($this->records) === 1 && preg_match('/^v=spf1\s+-all$/i', trim($this->records[0])) === 1;
    }

    /** How many internet addresses are allowed by numbers. Servers behind a, mx and exists are not in it. */
    public function addresses(): int
    {
        $sum = 0;
        $end = -1;
        $ranges = $this->ranges;
        sort($ranges);
        foreach ($ranges as [$from, $to]) {
            $from = max($from, $end + 1);
            if ($to >= $from) {
                $sum += $to - $from + 1;
                $end = $to;
            }
        }

        return $sum;
    }

    /** @param list<string> $texts @return list<string> */
    public static function lines(array $texts): array
    {
        return array_values(array_filter($texts, fn ($t) => preg_match('/^v=spf1(?:\s|$)/i', $t) === 1));
    }

    /**
     * @param  list<string>  $path  the names on the way here, so a circle is seen
     * @param  bool  $pass  a sender found here passes the whole check
     * @param  bool  $main  the "all" of this line decides about everybody else: the own line, or the one it hands over to
     */
    private function walk(string $domain, string $line, int $depth, array $path, bool $pass, bool $main): void
    {
        $terms = preg_split('/\s+/', trim(substr($line, 6)), -1, PREG_SPLIT_NO_EMPTY);
        $this->lookups < self::STOP && $this->dns->load(self::next($line, $domain));
        $ended = false;
        $redirect = null;

        foreach ($terms as $term) {
            if ($ended && ! str_contains($term, '=')) {
                $depth || $this->faults[] = "\"{$term}\" stands after \"all\", so nobody reads it.";

                continue;
            }
            if (preg_match('/^([a-z][a-z0-9._-]*)=(.*)$/i', $term, $m)) {
                strtolower($m[1]) === 'redirect' && $redirect = strtolower(rtrim($m[2], '.'));

                continue;
            }
            if (! preg_match('/^([+~?-]?)(all|include|a|mx|ptr|exists|ip4|ip6)(?=[:\/]|$)(?::([^\/]*|[0-9a-f:.]+))?((?:\/\d{1,3})?(?:\/\/\d{1,3})?)$/i', $term, $m)) {
                $this->faults[] = "\"{$term}\"".($depth ? " in the line of {$domain}" : '').' is not a word of SPF. One unknown word breaks the whole line.';

                continue;
            }
            [, $sign, $word, $value, $size] = $m + ['', '', '', '', ''];
            $sign = $sign ?: '+';
            $word = strtolower($word);
            $value = strtolower(rtrim($value, '.'));

            match ($word) {
                'all' => $this->all($domain, $sign, $pass, $main),
                'ip4', 'ip6' => $this->address($word, $value, $size, $sign === '+' && $pass, $term, $domain),
                'include' => $this->follow($value, $term, $depth, $path, $pass && $sign === '+'),
                default => $this->lookup($word, $value ?: $domain, $term, $depth),
            };
            $ended = $ended || $word === 'all';
        }

        if ($redirect !== null && ! $ended) {
            $this->follow($redirect, "redirect={$redirect}", $depth, $path, $pass, $main);
        }
    }

    /** Everything one line will need, so it can be asked at once. @return list<array{0: string, 1: string}> */
    public static function next(string $line, string $domain): array
    {
        $ask = [];
        foreach (preg_split('/\s+/', trim($line)) as $term) {
            if (preg_match('/^[+~?-]?include:([^\s%]+)$|^redirect=([^\s%]+)$/i', $term, $m)) {
                $ask[] = [rtrim(end($m), '.'), 'TXT'];
            } elseif (preg_match('/^[+~?-]?(a|mx)(?::([^\s%\/]+))?(?:\/|$)/i', $term, $m)) {
                $ask[] = [rtrim($m[2] ?? '', '.') ?: $domain, strtoupper($m[1])];
            }
        }

        return array_slice($ask, 0, 30);
    }

    private function all(string $domain, string $sign, bool $pass, bool $main): void
    {
        // Inside an include only a "pass" counts, so there +all opens the door and every other sign does nothing.
        if ($main) {
            $this->end = $sign;
        }
        if ($sign === '+' && $pass) {
            $this->open ??= $domain !== $this->domain ? "+all in the line of {$domain}" : '+all';
        }
    }

    private function address(string $word, string $value, string $size, bool $pass, string $term, string $domain): void
    {
        $four = $word === 'ip4';
        $bits = $size === '' ? ($four ? 32 : 128) : (int) ltrim($size, '/');
        if (! filter_var($value, FILTER_VALIDATE_IP, $four ? FILTER_FLAG_IPV4 : FILTER_FLAG_IPV6) || $bits > ($four ? 32 : 128) || str_contains($size, '//')) {
            $this->faults[] = "\"{$term}\"".($domain === $this->domain ? '' : " in the line of {$domain}").' is not a valid address.';

            return;
        }
        if ($pass && $bits < 2) {
            $this->open ??= $term;
        }
        if ($pass && $four) {
            $from = ip2long($value) & ($bits ? (~0 << (32 - $bits)) & 0xFFFFFFFF : 0);
            $this->ranges[] = [$from, $from + 2 ** (32 - $bits) - 1];
        }
    }

    private function lookup(string $word, string $name, string $term, int $depth): void
    {
        $this->lookups++;
        $note = '';
        if ($word === 'ptr') {
            $this->ptr = true;
            $note = 'Slow and no longer recommended';
        } elseif (str_contains($name, '%')) {
            $note = 'Depends on the sender';
        } elseif ($word !== 'exists' && $this->lookups < self::STOP && $this->dns->ask($name, strtoupper($word))['data'] === []) {
            $this->empty++;
            $note = 'Leads to nothing';
        }
        $this->tree[] = ['depth' => $depth + 1, 'text' => $term, 'cost' => 1, 'note' => $note];
    }

    private function follow(string $name, string $term, int $depth, array $path, bool $pass, bool $main = false): void
    {
        $this->lookups++;
        $depth || $this->includes[] = $name;
        $line = ['depth' => $depth + 1, 'text' => $term, 'cost' => 1, 'note' => ''];

        if ($name === '' || str_contains($name, '%')) {
            $name === '' && $this->faults[] = "\"{$term}\" has no name behind it.";
            $this->tree[] = ['note' => $name === '' ? 'Empty' : 'Depends on the sender'] + $line;

            return;
        }
        if (in_array($name, $path, true)) {
            $this->faults[] = "The line runs in a circle at {$name}.";
            $this->tree[] = ['note' => 'Runs in a circle'] + $line;

            return;
        }
        if ($this->lookups >= self::STOP || $depth > 9) {
            $this->counted = false;

            return;
        }
        $answer = $this->dns->ask($name);
        $found = self::lines($answer['data']);
        $this->tree[] = $line;
        if ($answer['code'] !== null && $answer['data'] === []) {
            $this->empty++;
        }
        if (count($found) !== 1) {
            $this->tree[array_key_last($this->tree)]['note'] = $answer['code'] === null ? 'No answer right now' : ($found ? 'More than one SPF line' : 'No SPF line there');
            $answer['code'] === null || $this->faults[] = $found ? "{$name} has more than one SPF line, and yours includes it." : "\"{$term}\" points to a name without an SPF line. That breaks yours too.";

            return;
        }

        $this->tree[array_key_last($this->tree)]['note'] = $found[0];
        $this->walk($name, $found[0], $depth + 1, [...$path, $name], $pass, $main);
    }
}
