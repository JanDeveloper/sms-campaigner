<?php

namespace App\Providers\Filament;

use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\AuthManager;
use App\Extensions\CustomSessionGuard;

class CustomAuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Extend the auth manager with custom guard
        $this->app->extend('auth', function (AuthManager $auth) {
            $auth->extend('custom-session', function ($app, $name, array $config) {
                $provider = $app['auth']->createUserProvider($config['provider'] ?? null);
                $guard = new CustomSessionGuard(
                    $name, 
                    $provider, 
                    $app['session']->driver(), 
                    $app['request']
                );
                
                if (method_exists($guard, 'setCookieJar')) {
                    $guard->setCookieJar($app['cookie']);
                }
                
                $guard->setDispatcher($app['events']);
                
                return $guard;
            });
            
            return $auth;
        });
    }
}
