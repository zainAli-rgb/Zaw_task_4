<?php

namespace App\Providers;

use App\Repositories\CompanyRepo;
use App\Interfaces\CompanyRepoInterface;
use App\Repositories\EmployeeRepo;
use App\Interfaces\EmployeeRepoInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Interfaces\UserRepoInterface::class,
            \App\Repositories\UserRepo::class
        );
        $this->app->bind(
            EmployeeRepoInterface::class,
            EmployeeRepo::class
        );
        $this->app->bind(
            CompanyRepoInterface::class,
            CompanyRepo::class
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
