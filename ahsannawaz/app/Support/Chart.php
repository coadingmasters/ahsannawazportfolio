<?php

namespace App\Support;

/**
 * Geometry for the dashboard's SVG figures.
 *
 * Every chart is plotted here, server-side, and shipped as finished SVG, so
 * the shapes are correct on the page whether or not the animation script
 * runs. These helpers only turn numbers into path strings — no colour and no
 * layout decisions, which stay in the stylesheet and the view.
 *
 * Angles are degrees clockwise from twelve o'clock, because that is how a
 * donut or a gauge is described out loud.
 */
final class Chart
{
    /** Decimal places kept in path output — more is wasted bytes at these sizes. */
    private const P = 2;

    /**
     * A smooth cubic-Bézier path through every point.
     *
     * Catmull-Rom control points converted to Bézier, so the curve passes
     * exactly through each sample instead of being pulled off it — the sample
     * IS the number being read, so it may not drift.
     *
     * Control points are clamped to each segment's own y-range. Unclamped
     * Catmull-Rom overshoots after a flat run, which on a cumulative series
     * would dip the curve below a value it never went below.
     *
     * @param  list<array{0: float|int, 1: float|int}>  $pts
     */
    public static function smooth(array $pts, float $tension = 0.9): string
    {
        $pts = array_values($pts);
        $n = count($pts);

        if ($n === 0) {
            return '';
        }
        if ($n === 1) {
            return 'M '.self::xy($pts[0]);
        }
        if ($n === 2) {
            return 'M '.self::xy($pts[0]).' L '.self::xy($pts[1]);
        }

        $d = 'M '.self::xy($pts[0]);

        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $pts[max(0, $i - 1)];
            $p1 = $pts[$i];
            $p2 = $pts[$i + 1];
            $p3 = $pts[min($n - 1, $i + 2)];

            $lo = min($p1[1], $p2[1]);
            $hi = max($p1[1], $p2[1]);

            $c1 = [
                $p1[0] + ($p2[0] - $p0[0]) / 6 * $tension,
                min($hi, max($lo, $p1[1] + ($p2[1] - $p0[1]) / 6 * $tension)),
            ];
            $c2 = [
                $p2[0] - ($p3[0] - $p1[0]) / 6 * $tension,
                min($hi, max($lo, $p2[1] - ($p3[1] - $p1[1]) / 6 * $tension)),
            ];

            $d .= ' C '.self::xy($c1).' '.self::xy($c2).' '.self::xy($p2);
        }

        return $d;
    }

    /**
     * The same curve closed down to a baseline, for a filled wave.
     *
     * @param  list<array{0: float|int, 1: float|int}>  $pts
     */
    public static function wave(array $pts, float $baseY, float $tension = 0.9): string
    {
        $pts = array_values($pts);

        if (count($pts) < 2) {
            return '';
        }

        $first = $pts[0];
        $last = $pts[count($pts) - 1];

        return self::smooth($pts, $tension)
            .' L '.self::n($last[0]).','.self::n($baseY)
            .' L '.self::n($first[0]).','.self::n($baseY)
            .' Z';
    }

    /**
     * A band between two curves — the upper edge forward, the lower back.
     * Used for the stacked stream, where each layer sits on the one below.
     *
     * @param  list<array{0: float|int, 1: float|int}>  $top
     * @param  list<array{0: float|int, 1: float|int}>  $bottom
     */
    public static function band(array $top, array $bottom, float $tension = 0.9): string
    {
        $top = array_values($top);
        $bottom = array_values($bottom);

        if (count($top) < 2 || count($bottom) < 2) {
            return '';
        }

        $back = self::smooth(array_reverse($bottom), $tension);

        // Swap the reversed run's leading moveto for a lineto, so the whole
        // thing stays one subpath and fills as a single band.
        return self::smooth($top, $tension).' L '.ltrim(substr($back, 2)).' Z';
    }

    /** A point on a circle. Degrees clockwise from twelve o'clock. */
    public static function polar(float $cx, float $cy, float $r, float $deg): array
    {
        $rad = deg2rad($deg - 90);

        return [$cx + $r * cos($rad), $cy + $r * sin($rad)];
    }

    /** `x,y` for a point on a circle, ready to drop into a path or polygon. */
    public static function polarXY(float $cx, float $cy, float $r, float $deg): string
    {
        return self::xy(self::polar($cx, $cy, $r, $deg));
    }

    /**
     * One donut segment: an outer arc forward, an inner arc back.
     *
     * A full 360° segment is drawn as two half arcs — a single arc whose start
     * and end coincide is a no-op in SVG, which would silently drop the only
     * segment when every value sits in one category.
     */
    public static function donut(float $cx, float $cy, float $rOuter, float $rInner, float $from, float $to): string
    {
        $sweep = abs($to - $from);

        if ($sweep < 0.01) {
            return '';
        }

        if ($sweep >= 359.99) {
            $mid = $from + 180;

            return self::donut($cx, $cy, $rOuter, $rInner, $from, $mid)
                .' '.self::donut($cx, $cy, $rOuter, $rInner, $mid, $from + 359.99);
        }

        $large = $sweep > 180 ? 1 : 0;

        $o1 = self::polar($cx, $cy, $rOuter, $from);
        $o2 = self::polar($cx, $cy, $rOuter, $to);
        $i2 = self::polar($cx, $cy, $rInner, $to);
        $i1 = self::polar($cx, $cy, $rInner, $from);

        return 'M '.self::xy($o1)
            .' A '.self::n($rOuter).','.self::n($rOuter).' 0 '.$large.' 1 '.self::xy($o2)
            .' L '.self::xy($i2)
            .' A '.self::n($rInner).','.self::n($rInner).' 0 '.$large.' 0 '.self::xy($i1)
            .' Z';
    }

    /** One rose petal: a wedge from the centre out to an arc. */
    public static function petal(float $cx, float $cy, float $r, float $from, float $to): string
    {
        $sweep = abs($to - $from);

        if ($sweep < 0.01 || $r <= 0) {
            return '';
        }

        // A wedge has no hole, so the inner radius collapses to the centre.
        return self::donut($cx, $cy, $r, 0.001, $from, $to);
    }

    /**
     * A horizontal sine run, closed downward — the liquid in the gauge.
     *
     * Two of these at different phases overlap into something that reads as
     * water rather than as a plotted trig function.
     */
    public static function sine(float $x0, float $x1, float $y, float $amp, float $wavelength, float $phase, float $baseY): string
    {
        $pts = [];
        $steps = 48;

        for ($i = 0; $i <= $steps; $i++) {
            $x = $x0 + ($x1 - $x0) * ($i / $steps);
            $pts[] = [$x, $y + $amp * sin(2 * M_PI * (($x - $x0) / $wavelength) + $phase)];
        }

        // Already dense enough to look smooth, so join with straight segments
        // rather than paying for curve control points at every step.
        $d = 'M '.self::xy($pts[0]);

        foreach (array_slice($pts, 1) as $p) {
            $d .= ' L '.self::xy($p);
        }

        return $d.' L '.self::n($x1).','.self::n($baseY).' L '.self::n($x0).','.self::n($baseY).' Z';
    }

    /** `x,y` with the shared rounding. */
    private static function xy(array $p): string
    {
        return self::n($p[0]).','.self::n($p[1]);
    }

    /** Trim trailing zeros — `12` rather than `12.00` across hundreds of coords. */
    private static function n(float|int $v): string
    {
        return rtrim(rtrim(number_format((float) $v, self::P, '.', ''), '0'), '.') ?: '0';
    }
}
