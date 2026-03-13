<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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
    ->withExceptions(function (Exceptions $exceptions): void {
        $isApiRequest = fn (Request $r) => $r->expectsJson() || $r->is('api/*');

        $jsonError = fn (string $message, int $status, mixed $errors = null, mixed $trace = null) => response()->json([
            'success' => false,
            'error_message' => $message,
            'stack_trace' => $trace,
            'errors' => $errors,
            'status_code' => $status,
            'version' => '1.0.0',
        ], $status);

        // Specific handlers registered first (FIFO — checked first, return early on match)
        $exceptions->render(function (ValidationException $e, Request $request) use ($isApiRequest, $jsonError) {
            if ($isApiRequest($request)) {
                return $jsonError('Validation failed.', 422, $e->errors());
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) use ($isApiRequest, $jsonError) {
            if ($isApiRequest($request)) {
                return $jsonError('Resource not found.', 404);
            }
        });

        $exceptions->render(function (DomainException $e, Request $request) use ($isApiRequest, $jsonError) {
            if ($isApiRequest($request)) {
                return $jsonError($e->getMessage(), 422);
            }
        });

        // Catch-all registered last (only reached when no specific handler matched)
        $exceptions->render(function (Throwable $e, Request $request) use ($isApiRequest, $jsonError) {
            if ($isApiRequest($request)) {
                $isLocal = app()->environment('local');

                return $jsonError(
                    $isLocal ? $e->getMessage() : 'An unexpected error occurred.',
                    500,
                    null,
                    $isLocal ? $e->getTraceAsString() : null
                );
            }
        });
    })->create();
