<?php

namespace App\Providers;

use App\Models\LeaveApplication;
use App\Observers\LeaveApplicationObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register the LeaveApplication observer
        LeaveApplication::observe(LeaveApplicationObserver::class);
    }
}
