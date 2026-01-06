<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;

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
        // Configure authentication redirects
        Auth::shouldUse('student');
        
        // Set the login route for unauthenticated redirects
        $this->app['auth']->viaRequest('student', function () {
            return null; // Will redirect to named 'login' route
        });
    }
}
