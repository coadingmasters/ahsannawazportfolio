<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // The auth middleware defaults to a route named "login"; ours is
        // "admin.login", so without this guests hit a RouteNotFoundException.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        // The visitor counter is a beacon without a form, it only adds a number.
        // Mail programs take people off the list with one click, their secret address is the key.
        $middleware->validateCsrfTokens(except: ['hit', 'newsletter/leave/*']);

        // Likewise, send already-authenticated users to the admin dashboard
        // rather than the framework's default "/dashboard".
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Secrets from the settings are never kept for the next page.
        $exceptions->dontFlash(['mail_password', 'wa_token']);
    })->create();
