<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class SuspendedUserServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app['events']->listen('Illuminate\Auth\Events\Authenticated', function ($event) {
            $user = $event->user;

            if ($user && $user->status === 'suspend') {
                Auth::logout();

                request()->session()->invalidate();
                request()->session()->regenerateToken();

                abort(redirect()->route('login')->with(
                    'error',
                    'Your account has been suspended. Please contact admin.'
                ));
            }
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
