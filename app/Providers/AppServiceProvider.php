<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Model;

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
        // 1. Super Admin "God Mode"
        // This grants all permissions to the 'admin' role regardless of the database entries.
        Gate::before(function ($user, $ability) {
            return $user->hasRole('admin') ? true : null;
        });

        // 2. Force HTTPS in Production
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // 3. Security & Performance: Prevent Lazy Loading
        // This throws an error in local development if you have an N+1 query bug,
        // ensuring your API stays fast.
        Model::preventLazyLoading(! app()->isProduction());

        // 4. Prevent Silently Discarding Attributes
        // Throws an exception if you try to fill a field that isn't in $fillable.
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());
    }
}
