<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\CheckGuardMiddleware;
use App\Http\Middleware\EmailVerifiedByGuard;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [__DIR__ . '/../routes/web.php', __DIR__ . '/../routes/admin.php'],
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'authCheck' => CheckGuardMiddleware::class,
            'verified.guard' => EmailVerifiedByGuard::class,
            
            
        ]);
    })->withEvents(discover: [
    __DIR__.'/../app/Listeners',
])

    ->withExceptions(function (Exceptions $exceptions): void {})->create();
