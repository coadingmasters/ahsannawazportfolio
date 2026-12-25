<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/** Real checks of the live site for the dashboard. */
final class Health
{
    /** Days until the security certificate ends. Nothing on a site without https. */
    public static function certificateDays(): ?int
    {
        $url = parse_url((string) config('app.url'));

        if (($url['scheme'] ?? '') !== 'https' || app()->runningUnitTests()) {
            return null;
        }

        $end = Cache::remember('health:certificate', now()->addHours(6), function () use ($url) {
            $context = stream_context_create(['ssl' => ['capture_peer_cert' => true, 'SNI_enabled' => true, 'peer_name' => $url['host']]]);
            $line = @stream_socket_client("ssl://{$url['host']}:443", $code, $text, 3, STREAM_CLIENT_CONNECT, $context);
            $data = $line ? openssl_x509_parse(stream_context_get_params($line)['options']['ssl']['peer_certificate']) : null;

            return $data['validTo_time_t'] ?? 0;
        });

        return $end ? max(0, (int) floor(($end - time()) / 86400)) : null;
    }

    /** The copy of the database that every deploy makes first. */
    public static function lastBackup(): ?array
    {
        $files = glob(storage_path('app/private/backups/db-*')) ?: [];

        if (! $files) {
            return null;
        }

        return ['at' => Carbon::createFromTimestamp(max(array_map('filemtime', $files))), 'count' => count($files)];
    }
}
