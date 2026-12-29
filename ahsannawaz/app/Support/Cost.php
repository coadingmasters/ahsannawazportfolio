<?php

namespace App\Support;

use App\Models\Setting;

/**
 * The cost tool: config/cost.php with the prices saved in the admin settings.
 * js/cost.js calculates the same way in the browser. What a visitor chose travels as one
 * short word in the address, "crm.pipeline.roles.connect-2~portal": the kind, the parts
 * of the first version and after ~ the parts for later. Prices never travel, they are always taken from here.
 */
class Cost
{
    public const KEY = 'cost_prices';

    /** @return array<string, int> the prices the owner saved */
    public static function saved(): array
    {
        $saved = json_decode((string) rescue(fn () => Setting::get(self::KEY), null, false), true);

        return array_filter(array_map('intval', is_array($saved) ? $saved : []), fn ($price) => $price > 0);
    }

    /** @return array<string, array{name: string, text: string, price: int, days: float, shot: ?string, most: int}> */
    public static function parts(): array
    {
        $saved = self::saved();

        return collect(config('cost.parts'))->map(fn ($part, $key) => [
            'name' => $part[0], 'text' => $part[1], 'price' => $saved[$key] ?? $part[2], 'days' => $part[3], 'shot' => $part[4] ?? null, 'most' => $part[5] ?? 1,
        ])->all();
    }

    /** The kinds of projects, each with the price of its base. */
    public static function kinds(): array
    {
        $parts = self::parts();
        $packages = Packages::prices();

        return collect(config('cost.kinds'))->map(function ($kind) use ($parts, $packages) {
            $package = $packages[$kind['package']] ?? $kind['price'];
            $inside = collect($kind['in'])->sum(fn ($key) => $parts[$key]['price']);

            return ['start' => max($kind['least'], $package - $inside)] + $kind;
        })->all();
    }

    /** What the browser needs. */
    public static function data(): array
    {
        return [
            'spread' => config('cost.spread'),
            'kinds' => collect(self::kinds())->map(fn ($kind) => collect($kind)->only('name', 'title', 'base', 'start', 'weeks', 'in', 'parts'))->all(),
            'parts' => self::parts(),
        ];
    }

    /** Low and high end of a price. */
    public static function range(int $sum): array
    {
        return [$sum, (int) (ceil($sum * config('cost.spread') / 50) * 50)];
    }

    /**
     * A plan from the address, or null when it is not one.
     *
     * @return array{kind: string, title: string, now: array<string, int>, later: array<string, int>, sum: int, range: array{int, int}, weeks: array{int, int}, code: string}|null
     */
    public static function read(mixed $code): ?array
    {
        if (! is_string($code) || strlen($code) > 400 || ! preg_match('/^[a-z0-9.~-]+$/', $code)) {
            return null;
        }
        [$first, $second] = array_pad(explode('~', $code, 2), 2, '');
        $words = explode('.', $first);
        $kinds = self::kinds();
        if (! $kind = $kinds[$key = array_shift($words)] ?? null) {
            return null;
        }

        $parts = self::parts();
        $take = function (array $words) use ($kind, $parts) {
            $list = [];
            foreach ($words as $word) {
                [$part, $count] = array_pad(explode('-', $word, 2), 2, 1);
                if (in_array($part, $kind['parts'], true)) {
                    $list[$part] = max(1, min($parts[$part]['most'], (int) $count));
                }
            }

            // Always in the same order, so one choice has one address.
            return array_replace(array_intersect_key(array_flip($kind['parts']), $list), $list);
        };
        $now = $take($words);
        $later = array_diff_key($take(explode('.', $second)), $now);

        $sum = $kind['start'] + self::sum($now, $parts);
        $days = collect($now)->map(fn ($n, $part) => $n * $parts[$part]['days'])->sum() - collect($kind['in'])->sum(fn ($part) => $parts[$part]['days']);
        // From the weeks of the package, and from there the parts that are more or less.
        $weeks = [max(1, (int) round($kind['weeks'][0] + $days / 5)), max(1, (int) ceil($kind['weeks'][1] + $days / 5 * 1.4))];

        return ['kind' => $key, 'title' => $kind['title'], 'now' => $now, 'later' => $later, 'sum' => $sum, 'range' => self::range($sum), 'weeks' => $weeks, 'code' => self::code($key, $now, $later)];
    }

    private static function sum(array $list, array $parts): int
    {
        return (int) collect($list)->map(fn ($n, $part) => $n * $parts[$part]['price'])->sum();
    }

    private static function code(string $kind, array $now, array $later): string
    {
        $words = fn (array $list) => collect($list)->map(fn ($n, $part) => $n > 1 ? "{$part}-{$n}" : $part)->implode('.');

        return trim($kind.'.'.$words($now), '.').($later ? '~'.$words($later) : '');
    }

    /** A plan in words, for the note of a call, the contact form and WhatsApp. */
    public static function words(array $plan): string
    {
        $parts = self::parts();
        $names = fn (array $list) => collect($list)->map(fn ($n, $part) => $parts[$part]['name'].($n > 1 ? " x{$n}" : ''))->implode(', ');
        $usd = fn (int $n) => '$'.number_format($n);

        return implode("\n", array_filter([
            "My plan from the cost tool: {$plan['title']}",
            'First version: '.implode(', ', array_filter([self::kinds()[$plan['kind']]['base'][0], $names($plan['now'])])),
            $plan['later'] ? 'Later: '.$names($plan['later']) : null,
            "Rough price: {$usd($plan['range'][0])} to {$usd($plan['range'][1])}, ".self::weeks($plan['weeks']),
        ]));
    }

    /** @param array{int, int} $weeks */
    public static function weeks(array $weeks): string
    {
        return $weeks[0] === $weeks[1] ? $weeks[0].($weeks[0] === 1 ? ' week' : ' weeks') : "{$weeks[0]} to {$weeks[1]} weeks";
    }

    /** The same shape as Packages::chosen(), for the contact form. */
    public static function chosen(mixed $code): ?array
    {
        if (! $plan = self::read($code)) {
            return null;
        }

        return ['project' => config("cost.kinds.{$plan['kind']}.project"), 'message' => self::words($plan)."\n\nMy business: "];
    }
}
