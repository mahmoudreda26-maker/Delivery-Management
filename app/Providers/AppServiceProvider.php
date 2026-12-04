<?php

namespace App\Providers;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use App\Company\CompanyContext;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(
            CompanyContext::class,
            fn() => new CompanyContext()
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        RateLimiter::for('login', function ($request) {
            return Limit::perMinute(5)
                ->by(
                    $request->string('email')->lower() . '|' . $request->ip()
                );
        });
    }
}
