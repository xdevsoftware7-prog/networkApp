<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            // s'il s'agit d'un fetch (appel ajax)
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Session Expire',
                    'route' => route('showLogin')
                ], 419);
            }
            // return to_route('showLogin')->with('error', 'Votre session a expiré pour des raisons de sécurité, vous devez reconnecter');
            return null;
        });
    })->create();
