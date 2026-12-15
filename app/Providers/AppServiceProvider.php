<?php

namespace App\Providers;

use App\Domain\Consultations\AbstractSchedulePolicy;
use App\Domain\Consultations\ScheduleConflictPolicy;
use App\Domain\Consultations\ExtendedSchedulePolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ScheduleConflictPolicy::class,
            function () {
                $gap = (int) config('app.consultation_schedule_gap', 30);

                if ($gap >= 60) {
                    return new ExtendedSchedulePolicy();
                }

                return AbstractSchedulePolicy::standard();
            }
        );
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}