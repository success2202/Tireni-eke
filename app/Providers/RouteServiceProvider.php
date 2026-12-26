<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $limits = config('security.rate_limits');

        RateLimiter::for('global', fn (Request $request) => $this->limit(Limit::perMinute($limits['global_per_minute']), $request->ip()));

        // Counted per form, so refreshing the captcha does not use up login attempts.
        RateLimiter::for('forms', fn (Request $request) => $this->limit(Limit::perMinute($limits['forms_per_minute']), $request->path().'|'.$request->ip()));

        RateLimiter::for('contact', fn (Request $request) => [
            $this->limit(Limit::perMinute($limits['forms_per_minute']), 'minute|'.$request->ip()),
            $this->limit(Limit::perHour($limits['contact_per_hour']), 'hour|'.$request->ip()),
        ]);

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Key the limit and answer with plain text, because rendering a view would query the database.
     */
    private function limit(Limit $limit, string $key): Limit
    {
        return $limit->by($key)->response(fn (Request $request, array $headers) => response(
            'Too many requests. Please wait a moment and try again.', 429, $headers + ['Content-Type' => 'text/plain']
        ));
    }
}
