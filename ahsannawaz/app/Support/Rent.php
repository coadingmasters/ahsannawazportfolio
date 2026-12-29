<?php

namespace App\Support;

/**
 * HubSpot or an own CRM: what both cost over time. Prices of HubSpot: config/hubspot.php.
 * Prices of the own CRM: the cost tool, always the higher end of its range, so the comparison is not kinder to me.
 * js/hubspot.js calculates the same way in the browser.
 */
class Rent
{
    /** What HubSpot costs in one month. */
    public static function month(string $product, string $plan, int $team): int
    {
        $p = config("hubspot.products.{$product}.plans.{$plan}");

        return $p['base'] + max(0, $team - $p['inside']) * $p['seat'];
    }

    public static function hubspot(string $product, string $plan, int $team, int $months): int
    {
        return config("hubspot.products.{$product}.plans.{$plan}.once") + self::month($product, $plan, $team) * $months;
    }

    /** @return array{sum: int, code: string, weeks: array{int, int}} the price of an own CRM of this size */
    public static function own(string $size): array
    {
        $plan = Cost::read(config("hubspot.own.{$size}.2"));

        return ['sum' => $plan['range'][1], 'code' => $plan['code'], 'weeks' => $plan['weeks']];
    }

    /** The own CRM after so many months: building it, the server, and updates. */
    public static function mine(int $sum, int $months): int
    {
        return (int) round($sum + $months * (config('hubspot.server') + $sum * config('hubspot.care') / 1200));
    }

    /** The first month in which the own CRM has cost less in total, or null when that takes longer than ten years. */
    public static function even(string $product, string $plan, int $team, int $sum): ?int
    {
        for ($m = 1; $m <= 120; $m++) {
            if (self::mine($sum, $m) < self::hubspot($product, $plan, $team, $m)) {
                return $m;
            }
        }

        return null;
    }

    /** What the browser needs. */
    public static function data(): array
    {
        return config('hubspot.start') + [
            'products' => collect(config('hubspot.products'))->map(fn ($p) => ['full' => $p['full'], 'plans' => $p['plans']])->all(),
            'names' => config('hubspot.plans'),
            'sizes' => collect(config('hubspot.own'))->map(fn ($own, $key) => ['name' => $own[0]] + self::own($key))->all(),
            'server' => config('hubspot.server'), 'care' => config('hubspot.care'), 'most' => config('hubspot.most'),
        ];
    }
}
