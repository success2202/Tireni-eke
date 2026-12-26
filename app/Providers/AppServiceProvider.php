<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Services;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Loaded once per request instead of once for every view and partial.
        $this->app->scoped('site.shared', fn () => [
            'settings' => Setting::latest()->first(),
            'site_services' => Services::latest()->get(),
        ]);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
         view()->composer('*', function($view){
            $view->with($this->app->make('site.shared'));
            });
    }
}
