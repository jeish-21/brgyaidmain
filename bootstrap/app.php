<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnsureProfileIsComplete;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Tiyaking nakarehistro ang mga ito!
        $middleware->alias([
            'role' => CheckRole::class,
            'profile.complete' => EnsureProfileIsComplete::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
            if ($exception->getStatusCode() === 419
                && $request->routeIs('login.submit')
                && ! $request->expectsJson()) {
                return redirect()->route('login')
                    ->with('session_expired', 'Your login session expired. Please try signing in again.');
            }

            return null;
        });
    })->create();