<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Interfaces\Repositories\BusinessProfileRepositoryInterface;
use App\Repositories\BusinessProfileRepository;

use App\Interfaces\Services\BusinessProfileServiceInterface;
use App\Services\BusinessProfileService;

use App\Interfaces\Repositories\AuthRepositoryInterface;
use App\Repositories\AuthRepository;

use App\Interfaces\Services\AuthServiceInterface;
use App\Services\AuthService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        // Binding Repository Interface ke Repository
        $this->app->bind(
            BusinessProfileRepositoryInterface::class,
            BusinessProfileRepository::class
        );

        // Binding Service Interface ke Service
        $this->app->bind(
            BusinessProfileServiceInterface::class,
            BusinessProfileService::class
        );

        // Binding Authentication Repository
        $this->app->bind(
            AuthRepositoryInterface::class,
            AuthRepository::classs
        );

        // Binding Authentication Service
        $this->app->bind(
            AuthServiceInterface::class,
            AuthService::class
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
