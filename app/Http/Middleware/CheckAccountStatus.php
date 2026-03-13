<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        // check if user is authenticated
        if (auth()->check()) {
            $user = auth()->user();

            // check if user account is active
            if (!$user->is_active) {
                //if not active, log out user and redirect to login page
                auth()->logout();
                return redirect()->route('login')->with('error', 'Your account is inactive. Please contact support.');
            }
        }

        return $next($request);

    }
}
