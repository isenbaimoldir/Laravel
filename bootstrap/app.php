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
    ->withMiddleware(function (Middleware $middleware) { // Removed the colon at the end
        $middleware->alias([
            'check.account' => \App\Http\Middleware\CheckAccountStatus::class,
        ]);
    }) // <--- Added the missing ')' here to close withMiddleware
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();