<?php

declare(strict_types=1);

namespace App\Services\Example1;

use App\Services\Example1\Auth\Guard;
use App\Services\Example1\Console\Commands\CreateApiUserCommand;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class Example1ServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->bootConfiguration();
        $this->bootAuth();
        $this->bootCommands();

        $this->loadMigrationsFrom(__DIR__.'/migrations');
        $this->loadRoutesFrom(__DIR__.'/routes/api.php');
    }

    public function register(): void
    {
        $this->app->singleton('edb.auth.guard', function ($app) {
            return new Guard($app['request']);
        });
    }

    private function bootConfiguration(): void
    {
        $configPath = __DIR__.'/config/edb_api.php';

        if (file_exists($configPath)) {
            $this->mergeConfigFrom($configPath, 'edb_api');
        }

        $configPath = __DIR__.'/config/logging.php';

        if (file_exists($configPath)) {
            $this->mergeConfigFrom($configPath, 'logging.channels');
        }

        $configPath = __DIR__.'/config/auth.guards.php';

        if (file_exists($configPath)) {
            $this->mergeConfigFrom($configPath, 'auth.guards');
        }
    }

    private function bootAuth(): void
    {
        // Register custom guard
        Auth::extend('edb-api', function (Application $app) {
            return new Example1Guard($app['request']);
        });

        RateLimiter::for('edb_api', function (Request $request) {
            $isEnabled = (bool) Config::get('edb_api.rate_limiting.enabled');

            if ($isEnabled === false) {
                return Limit::none();
            }

            $maxAttempts = (int) Config::get('edb_api.rate_limiting.max_attempts');
            $decayMinutes = (int) Config::get('edb_api.rate_limiting.decay_minutes');

            return Limit::perMinute($maxAttempts, $decayMinutes)
                ->by($request->user()?->id ?: $request->ip());
        });
    }

    private function bootCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateApiUserCommand::class,
            ]);
        }
    }
}
