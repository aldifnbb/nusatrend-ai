<?php

use App\Helpers\ApiResponse;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;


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

        /**
         * Seluruh request API akan selalu menghasilkan
         * response JSON ketika terjadi exception.
         */
        $exceptions->shouldRenderJsonWhen(function () {
            return true;
        });

        /**
         * Menangani Validation Exception.
         */
        $exceptions->render(function (
            ValidationException $exception
        ) {
            return ApiResponse::error(
                'Validation Error',
                $exception->errors(),
                422
            );
        });

    })
    ->create();
