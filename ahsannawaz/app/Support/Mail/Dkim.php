<?php

namespace App\Support\Mail;

/** Looks for the DKIM keys of a domain. DNS has no list of them, so it asks for the usual names and draws what conclusions it can. */
class Dkim
{
    /** @var array<string, array{state: string, type: string, bits: int, test: bool, alias: ?string}> name of the key => what it is */
    public array $keys = [];

    /** yes: a working key, some: a key exists under a name we do not know, no: there is surely none, maybe: cannot be said */
    public string $found = 'maybe';

    public function __construct(Dns $dns, string $domain, array $names)
    {
        $random = self::random($domain);
        $base = "_domainkey.{$domain}";
        $dns->load(self::first($domain));
        $folder = $dns->ask($base)['code'];
        $free = $dns->ask("{$random}.{$domain}")['code'];
        $wild = $dns->ask("{$random}.{$base}");

        // "This name does not exist" for _domainkey means that nothing exists below it either (RFC 8020).
        // A line for every name with an empty key says the same on purpose.
        if ($folder === 3 || array_filter($wild['data'], fn ($t) => self::read($t)['state'] === 'off' && str_contains($t, 'p='))) {
            $this->found = 'no';
        }
        // Not every server knows that rule, so the first names are asked in any case.
        $names = $folder === 3 ? array_slice($names, 0, 6) : $names;
        $dns->load(array_map(fn ($n) => ["{$n}.{$base}", 'TXT'], $names));

        foreach ($names as $name) {
            $answer = $dns->ask("{$name}.{$base}");
            $line = array_find($answer['data'], fn ($t) => preg_match('/(?:^|;)\s*p\s*=/', $t) === 1);
            if ($line !== null && ! in_array($line, $wild['data'], true)) {
                $this->keys[$name] = self::read($line) + ['alias' => $answer['alias']];
            } elseif ($line === null && $answer['code'] === 3 && $answer['alias'] && $answer['alias'] !== $wild['alias']) {
                $this->keys[$name] = ['state' => 'nowhere', 'type' => '', 'bits' => 0, 'test' => false, 'alias' => $answer['alias']];
            }
        }

        if ($this->good()) {
            $this->found = 'yes';
        } elseif ($folder === 0 && $free === 3 && ! $this->keys) {
            $this->found = 'some';
        }
    }

    /** A key is there or promised, but it does not do its work. */
    public function hurt(): bool
    {
        return ! $this->good() && array_intersect(array_column($this->keys, 'state'), ['nowhere', 'weak', 'bad']) !== [];
    }

    /** What to ask before anything else. The random name shows how this DNS answers for names that are surely not there. */
    public static function first(string $domain): array
    {
        $random = self::random($domain);

        return [["_domainkey.{$domain}", 'TXT'], ["{$random}.{$domain}", 'TXT'], ["{$random}._domainkey.{$domain}", 'TXT']];
    }

    private static function random(string $domain): string
    {
        return 'no'.substr(hash('sha256', 'dkim'.$domain), 0, 14);
    }

    /** @return array<string, array> the keys that work */
    public function good(): array
    {
        return array_filter($this->keys, fn ($k) => $k['state'] === 'good' || $k['state'] === 'short');
    }

    /** @return array{state: string, type: string, bits: int, test: bool} */
    public static function read(string $line): array
    {
        $tags = Dmarc::read($line);
        $type = strtolower($tags['k'] ?? 'rsa');
        $key = preg_replace('/\s+/', '', $tags['p'] ?? '');
        $out = ['state' => 'good', 'type' => $type, 'bits' => 0, 'test' => in_array('y', explode(':', strtolower($tags['t'] ?? '')), true)];

        if ($key === '') {
            return ['state' => 'off'] + $out;
        }
        if ($type === 'ed25519') {
            return ['state' => strlen((string) base64_decode($key, true)) === 32 ? 'good' : 'bad', 'bits' => 256] + $out;
        }
        $open = openssl_pkey_get_public("-----BEGIN PUBLIC KEY-----\n".chunk_split($key, 64, "\n").'-----END PUBLIC KEY-----');
        $out['bits'] = $open ? (int) openssl_pkey_get_details($open)['bits'] : 0;
        $out['state'] = match (true) {
            $out['bits'] === 0 => 'bad',
            $out['bits'] < 1024 => 'weak',
            $out['bits'] < 2048 => 'short',
            default => 'good',
        };

        return $out;
    }
}
