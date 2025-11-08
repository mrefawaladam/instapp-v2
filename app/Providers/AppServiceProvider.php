<?php

namespace App\Providers;

use App\Domain\Contracts\Repositories\AuthRepositoryInterface;
use App\Domain\Contracts\Repositories\UserRepositoryInterface;
use App\Domain\Contracts\Services\AuthServiceInterface;
use App\Domain\Contracts\Services\UserServiceInterface;
use App\Domain\Repositories\AuthRepository;
use App\Domain\Repositories\UserRepository;
use App\Domain\Services\AuthService;
use App\Domain\Services\UserService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repository Bindings
        $this->app->bind(
            AuthRepositoryInterface::class,
            AuthRepository::class
        );

        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        // Service Bindings
        $this->app->bind(
            AuthServiceInterface::class,
            AuthService::class
        );

        $this->app->bind(
            UserServiceInterface::class,
            UserService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
