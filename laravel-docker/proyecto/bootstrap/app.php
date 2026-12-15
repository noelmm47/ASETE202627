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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'rol' => \App\Http\Middleware\RolAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Antes: app/Includes/exceptions.php con set_exception_handler()
        $exceptions->render(function (App\Exceptions\MaterialNoEncontradoException $e, Request $request) {
            return response('Material no encontrado: ' . $e->getMessage(), 404);
        });

        $exceptions->render(function (App\Exceptions\MaterialNoDisponibleException $e, Request $request) {
            return response('No se pudo completar el préstamo: ' . $e->getMessage(), 400);
        });
    })
    ->create();
