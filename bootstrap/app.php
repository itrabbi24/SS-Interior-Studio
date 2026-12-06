<?php

use App\Support\ErrorReporter;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Language switch writes a plain JS cookie; don't try to decrypt it.
        $middleware->encryptCookies(except: ['locale']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        // Store 5xx errors (DB + storage/logs/errors-*.log) with a reference shown to the visitor.
        $exceptions->report(fn (Throwable $e) => ErrorReporter::report($e));
        // API: friendly 5xx JSON with the reference (details only when APP_DEBUG=true).
        $exceptions->respond(function ($response) {
            if (ErrorReporter::$ref && $response instanceof JsonResponse && $response->getStatusCode() >= 500) {
                $data = config('app.debug') ? $response->getData(true) : ['message' => 'Something went wrong on our side.'];
                $response->setData($data + ['ref' => ErrorReporter::$ref]);
            }

            return $response;
        });
    })->create();
