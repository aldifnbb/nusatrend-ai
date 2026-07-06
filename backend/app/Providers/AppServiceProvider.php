<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
use App\Interfaces\Repositories\AuthRepositoryInterface;
use App\Repositories\AuthRepository;

use App\Interfaces\Services\AuthServiceInterface;
use App\Services\AuthService;

/*
|--------------------------------------------------------------------------
| Business Profile
|--------------------------------------------------------------------------
*/
use App\Interfaces\Repositories\BusinessProfileRepositoryInterface;
use App\Repositories\BusinessProfileRepository;

use App\Interfaces\Services\BusinessProfileServiceInterface;
use App\Services\BusinessProfileService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Authentication
        |--------------------------------------------------------------------------
        */

        $this->app->bind(
            AuthRepositoryInterface::class,
            AuthRepository::class
        );

        $this->app->bind(
            AuthServiceInterface::class,
            AuthService::class
        );

        /*
        |--------------------------------------------------------------------------
        | Business Profile
        |--------------------------------------------------------------------------
        */

        $this->app->bind(
            BusinessProfileRepositoryInterface::class,
            BusinessProfileRepository::class
        );

        $this->app->bind(
            BusinessProfileServiceInterface::class,
            BusinessProfileService::class
        );
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        //
    }
}
