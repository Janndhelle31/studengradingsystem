<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the authenticated user is a program_head (admin)
        if (Auth::check() && Auth::user()->user_role !== 'admin') {  // Only 'program_head' can access the admin routes
            return redirect('/');  // Redirect to home if not an admin (program_head)
        }

        // Proceed with the request if the user is a program_head (admin)
        return $next($request);
    }
}
