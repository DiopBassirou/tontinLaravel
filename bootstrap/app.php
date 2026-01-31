<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {

    $exceptions->render(function (ValidationException $e, $request) {

        if ($request->expectsJson()) {

            $errors = $e->errors();

            $firstField = array_key_first($errors);
            $firstMessage = $errors[$firstField][0];

            if (str_contains($firstMessage, ':')) {
                [$code, $message] = explode(':', $firstMessage, 2);
            } else {
                $code = 'VALIDATION_ERROR';
                $message = $firstMessage;
            }

            return response()->json([
                'success' => false,
                'code' => $code,
                'message' => $message,
                'field' => $firstField,
                'errors' => $errors
            ], 422);
        }
    });

})    ->create(); // ← OBLIGATOIRE

