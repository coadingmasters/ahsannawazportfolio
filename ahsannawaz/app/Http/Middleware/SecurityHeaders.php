<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Tells the browser: only https, never inside a page of someone else, no guessing of file types. */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        headers_sent() || header_remove('X-Powered-By');
        $policy = "base-uri 'self'; object-src 'none'; frame-ancestors 'self'";

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=15552000');
            $policy .= '; upgrade-insecure-requests';
        }
        foreach ([
            'Content-Security-Policy' => $policy,
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=()',
        ] as $name => $value) {
            $response->headers->has($name) || $response->headers->set($name, $value);
        }

        return $response;
    }
}
