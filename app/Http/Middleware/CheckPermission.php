<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): mixed
    {
        $user = $request->user();
        if (!$user) {
            abort(401);
        }

        if ($user->hasRole('Admin')) {
            return $next($request);
        }

        if (!$user->hasPermissionTo($permission)) {
            // abort(403, 'Access Denied.');
            return redirect()->back();
        }

        return $next($request);
    }
}
