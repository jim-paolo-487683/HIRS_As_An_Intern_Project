<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\Company;
use App\Models\Employee; // Add this
use App\Observers\EmployeeObserver; // Add this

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
        // Registering the Observer
        Employee::observe(EmployeeObserver::class);
    }
}
