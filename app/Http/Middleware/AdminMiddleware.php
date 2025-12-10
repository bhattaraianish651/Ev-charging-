<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        
        // Check if user is logged in and is admin
        if (Auth::check() && Auth::user()->usertype === 'admin') {
            return $next($request);
        }

        // Not admin → redirect home with message
        return redirect('/')->with('error', 'You do not have admin access.');
    }
}
