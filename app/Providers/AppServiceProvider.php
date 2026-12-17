<?php

namespace App\Providers;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Gate;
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
        Auth::provider('configured', fn (Application $app): ConfiguredUserProvider => new ConfiguredUserProvider(
            $app->environment('local', 'testing') ? Config::array('demo-auth.users') : [],
        ));

        Gate::define('access-admin', fn (GenericUser $user): bool => $user->role === 'admin');
    }
}
