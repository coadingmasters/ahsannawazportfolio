<?php

namespace App\Support;

/** width and height of a picture, so the page keeps its place free and nothing jumps while it loads. */
class Pic
{
    private static array $known = [];

    public static function size(?string $url): string
    {
        $path = rawurldecode((string) parse_url((string) $url, PHP_URL_PATH));
        if ($path === '' || str_contains($path, '..')) {
            return '';
        }

        return self::$known[$path] ??= is_file($file = public_path(ltrim($path, '/'))) && ($size = @getimagesize($file)) && $size[0] > 0
            ? "width=\"{$size[0]}\" height=\"{$size[1]}\"" : '';
    }
}
