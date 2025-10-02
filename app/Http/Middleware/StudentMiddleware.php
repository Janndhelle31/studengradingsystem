<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentMiddleware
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
        // Check if the user is authenticated and is a student
        if (Auth::check()) {
            if (Auth::user()->user_role !== 'student') {
                // If the user is not a student, redirect to a specific page
                return redirect()->route('login')->with('error', 'Access denied. You are not a student.');
            }
        } else {
            // If the user is not authenticated, redirect to the login page
            return redirect()->route('login')->with('error', 'You need to login first.');
        }

        // If the user is a student, allow the request to proceed
        return $next($request);
    }
}
