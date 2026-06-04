<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TwoFactorMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        // 2fa_user_id session mein nahi hai — login page pe bhejo
        if (!session('2fa_user_id')) {
            return redirect()->route('login')
                ->with('error', 'Session expired. Please login again.');
        }

        return $next($request);
    }
}