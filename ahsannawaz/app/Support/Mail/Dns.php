<?php

namespace App\Support\Mail;

use GuzzleHttp\Handler\CurlMultiHandler;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Asks public DNS services over https, many questions at once. It never opens a connection to the domain itself.
 * An answer is ['code' => 0 found | 3 no such name | null no answer, 'data' => list of texts, 'alias' => the name it points to].
 */
class Dns
{
    private const TYPES = ['A' => 1, 'NS' => 2, 'CNAME' => 5, 'MX' => 15, 'TXT' => 16];

    /** @var array<string, array{code: ?int, data: list<string>, alias: ?string}> */
    private array $known = [];

    /** @var array<string, true> services that gave no answer at all: they are not asked again in this check */
    private array $down = [];

    /** One connection for all questions of a check, that saves most of the time. */
    private ?CurlMultiHandler $line = null;

    /** Asks all questions that have no answer yet. @param list<array{0: string, 1: string}> $questions name and type */
    public function load(array $questions): void
    {
        $open = [];
        foreach ($questions as [$name, $type]) {
            $key = $this->key($name, $type);
            if (! isset($this->known[$key])) {
                self::allowed($name) ? $open[$key] = [$name, $type] : $this->known[$key] = ['code' => 3, 'data' => [], 'alias' => null];
            }
        }

        foreach (config('mailcheck.dns') as $service) {
            if (! $open || isset($this->down[$service])) {
                continue;
            }
            $before = count($open);
            $this->line ??= new CurlMultiHandler;
            $answers = Http::pool(fn (Pool $pool) => array_map(fn ($key) => $pool->as($key)->setHandler($this->line)->connectTimeout(3)->timeout(6)
                ->withOptions(['version' => 2.0])
                ->withHeaders(['Accept' => 'application/dns-json'])->get($service, ['name' => $open[$key][0], 'type' => $open[$key][1]]), array_keys($open)), 60);
            foreach ($answers as $key => $answer) {
                if ($read = $answer instanceof Response && $answer->successful() ? self::read($answer->json(), $open[$key][1]) : null) {
                    $this->known[$key] = $read;
                    unset($open[$key]);
                }
            }
            if (count($open) === $before && $before > 2) {
                $this->down[$service] = true;
            }
        }
        foreach (array_keys($open) as $key) {
            $this->known[$key] = ['code' => null, 'data' => [], 'alias' => null];
        }
    }

    /** @return array{code: ?int, data: list<string>, alias: ?string} */
    public function ask(string $name, string $type = 'TXT'): array
    {
        $this->load([[$name, $type]]);

        return $this->known[$this->key($name, $type)];
    }

    /** Only real public names go out. */
    private static function allowed(string $name): bool
    {
        return strlen($name) <= 253 && preg_match('/^(?:[a-z0-9_](?:[a-z0-9_-]{0,62})\.)+[a-z][a-z0-9-]{1,62}$/iD', $name) || preg_match('/^_dmarc\.[a-z][a-z0-9-]{1,62}$/iD', $name);
    }

    private static function read(mixed $json, string $type): ?array
    {
        // 0 is an answer, 3 is "this name does not exist". Everything else is a fault of a server on the way.
        if (! is_array($json) || ! in_array($code = $json['Status'] ?? null, [0, 3], true)) {
            return null;
        }
        $data = [];
        $alias = null;
        foreach (array_slice(is_array($json['Answer'] ?? null) ? $json['Answer'] : [], 0, 120) as $line) {
            $text = is_string($line['data'] ?? null) ? $line['data'] : '';
            if (($line['type'] ?? 0) === self::TYPES['CNAME'] && $type !== 'CNAME') {
                $alias = rtrim($text, '.');
            } elseif (($line['type'] ?? 0) === self::TYPES[$type]) {
                $data[] = $type === 'TXT' ? self::text($text) : rtrim(strtolower($text), '.');
            }
        }

        return ['code' => $code, 'data' => $data, 'alias' => $alias];
    }

    /** A long text comes as "part one" "part two" from one service and as one piece from the other. */
    private static function text(string $raw): string
    {
        if (preg_match('/^"(?:[^"\\\\]|\\\\.)*"(?:\s+"(?:[^"\\\\]|\\\\.)*")*$/s', $raw)) {
            preg_match_all('/"((?:[^"\\\\]|\\\\.)*)"/s', $raw, $parts);
            $raw = preg_replace('/\\\\(["\\\\;])/', '$1', implode('', $parts[1]));
        }

        return mb_substr(mb_scrub($raw), 0, 4096);
    }

    private function key(string $name, string $type): string
    {
        return $type.' '.strtolower($name);
    }
}
