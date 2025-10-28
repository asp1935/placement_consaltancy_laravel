<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $guard
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $guard=web)
    {
        // Ensure guard parameter is always provided
        if (empty($guard)) {
            abort(500, 'Guard not specified in middleware.');
        }

        // If user not logged in for that guard
        if (!Auth::guard($guard)->check()) {

            // Redirect based on guard
            if ($guard === 'student') {
                return redirect()->route('student.login')
                    ->with('error', 'Please login as student');
            }

            if ($guard === 'web') {
                return redirect()->route('admin.login')
                    ->with('error', 'Please login as admin');
            }

            // Default fallback
            return redirect('/')->with('error', 'Unauthorized access');
        }

        return $next($request);
    }
}
