<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
    $middleware->web(append: [
        \App\Http\Middleware\KiemTraPhienMiddleware::class,
    ]);

    $middleware->append(
        \App\Http\Middleware\BaoMatHeaderMiddleware::class
    );
})
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(
            function (
                ValidationException $e,
                Request $request
            ) {
                if ($request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Dữ liệu không hợp lệ.',
                        'errors' => $e->errors()
                    ], 422);
                }

                return null;
            }
        );
    })
    ->create();