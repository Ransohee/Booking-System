<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Interfaces\UserRepositoryInterface::class, \App\Repositories\UserRepository::class);
        $this->app->bind(\App\Interfaces\ServiceRepositoryInterface::class, \App\Repositories\ServiceRepository::class);
        $this->app->bind(\App\Interfaces\BookingRepositoryInterface::class, \App\Repositories\BookingRepository::class);
        $this->app->bind(\App\Interfaces\PaymentRepositoryInterface::class, \App\Repositories\PaymentRepository::class);
        $this->app->bind(\App\Interfaces\ScheduleRepositoryInterface::class, \App\Repositories\ScheduleRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
