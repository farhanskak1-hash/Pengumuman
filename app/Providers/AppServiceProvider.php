<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('cari-npm', function (Request $request) {
            $maxAttempts = (int) config('pengumuman.rate_limit_max_attempts', 20);

            return Limit::perMinute($maxAttempts)
                ->by($request->ip())
                ->response(function () {
                    return response()->view('pencarian', [
                        'rateLimitMessage' => config('pengumuman.messages.rate_limit'),
                    ], 429);
                });
        });
    }
}
