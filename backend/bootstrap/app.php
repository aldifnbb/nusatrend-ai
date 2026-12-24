<?php

use App\Helpers\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('api/*') ? null : '/');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(fn (Request $r) => $r->is('api/*') || $r->expectsJson());
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }
            if ($e instanceof ValidationException) {
                return ApiResponse::error('Periksa kembali isianmu.', $e->errors(), 422);
            }
            if ($e instanceof AuthenticationException) {
                return ApiResponse::error('Silakan masuk kembali.', null, 401);
            }
            $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
            $message = match ($status) {
                403 => 'Akses ditolak.',404 => 'Data tidak ditemukan.',405 => 'Metode tidak didukung.',
                429 => 'Terlalu banyak permintaan. Coba lagi sebentar.',
                default => 'Permintaan tidak dapat diproses.'
            };
            $response = ApiResponse::error($message, null, $status);
            if ($e instanceof HttpExceptionInterface) {
                $response->withHeaders($e->getHeaders());
            }

            return $response;
        });
    })->create();
