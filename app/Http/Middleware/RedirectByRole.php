<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    /**
     * After login, redirect users based on their role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            // If user is accessing the generic dashboard, redirect to their role-specific area
            if ($request->routeIs('dashboard')) {
                if ($user->hasRole('owner')) {
                    // Owner will later go to Filament admin, for now dashboard is fine
                    return $next($request);
                }

                if ($user->hasRole('barber')) {
                    return redirect()->route('barber.appointments');
                }

                // Customer stays on dashboard
                return $next($request);
            }
        }

        return $next($request);
    }
}
