<?php

namespace App\Providers;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;

class ResponseMacroServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /**
         * 401 Unauthorized
         */
        Response::macro('unauthorized', function (string $message = 'Unauthorized') {
            return Response::json([
                'message' => $message,
            ], 401);
        });

        /**
         * 422 Validation Error
         */
        Response::macro('validationError', function (string $error, string $name = 'validation', string $message = 'Validation failed') {
            return Response::json([
                'message' => $message,
                'errors' => [$name => $error],
            ], 422);
        });
    }
}
