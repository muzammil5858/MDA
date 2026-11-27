<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireInitialPasswordChange
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->must_change_password
            && !$request->routeIs('password.initial.*', 'logout')) {
            return redirect()->route('password.initial.show');
        }

        return $next($request);
    }
}
