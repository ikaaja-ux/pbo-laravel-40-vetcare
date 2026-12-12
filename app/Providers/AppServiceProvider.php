<?php

namespace App\Providers;

use App\Domain\Consultations\AbstractSchedulePolicy;
use App\Domain\Consultations\ScheduleConflictPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ScheduleConflictPolicy::class,
            fn () => AbstractSchedulePolicy::standard()
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
