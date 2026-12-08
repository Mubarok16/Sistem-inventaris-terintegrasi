<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function ($middleware) {
        $middleware->validateCsrfTokens(except: ['telegram/webhook']);
        $middleware->web(append: [\App\Http\Middleware\IndonesianFormValidation::class]);

        $middleware->alias([
            'hak_akses' => \App\Http\Middleware\Authenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Database\QueryException $e, \Illuminate\Http\Request $request) {
            if (!\App\Support\FormFailure::handles($request)) {
                return null;
            }

            $state = (string) ($e->errorInfo[0] ?? $e->getCode());
            $status = in_array($state, ['23505', '23503'], true) ? 409
                : (in_array($state, ['23502', '22001', '22P02', '22003', '22007', '22008', '23514'], true) ? 422 : 500);

            return \App\Support\FormFailure::response($request, \App\Support\FormFailure::databaseMessage($e), $status);
        });

        // Keep expected HTTP errors and validation redirects intact; hide unexpected technical details.
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            if (!\App\Support\FormFailure::handles($request)
                || $e instanceof \Illuminate\Validation\ValidationException
                || $e instanceof \Illuminate\Auth\AuthenticationException
                || $e instanceof \Illuminate\Http\Exceptions\HttpResponseException
                || $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                return null;
            }

            return \App\Support\FormFailure::response($request,
                'Terjadi kendala saat memproses data. Periksa apakah perubahan sudah tersimpan sebelum mencoba kembali, atau hubungi admin.');
        });
    })->create();
