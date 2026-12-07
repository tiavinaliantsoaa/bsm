<?php

namespace App\Providers;

use App\Auth\NoSqlAdminProvider;
use App\Data\SiteData;
use App\Repositories\AdminRepository;
use App\Support\NoSql\StoreFactory;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(StoreFactory::class, fn () => new StoreFactory((string) config('nosql.path')));
    }

    public function boot(): void
    {
        $this->forceHttpsWhenConfigured();
        $this->configureRateLimiting();

        Auth::provider('nosql-admins', fn ($app) => new NoSqlAdminProvider(
            $app->make(AdminRepository::class),
            $app['hash'],
        ));

        // Expose company data + navigation to every view without repeating in controllers.
        View::composer('*', function ($view) {
            $view->with('company', SiteData::company())
                ->with('navigation', SiteData::navigation());
        });
    }

    private function forceHttpsWhenConfigured(): void
    {
        $appUrl = (string) config('app.url');

        if ($this->app->environment('production') || str_starts_with($appUrl, 'https://')) {
            URL::forceHttps();
        }
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('admin-login', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return [
                Limit::perMinute(5)->by('admin-login:'.$email.'|'.$request->ip()),
                Limit::perMinute(20)->by('admin-login-ip:'.$request->ip()),
            ];
        });
    }
}
