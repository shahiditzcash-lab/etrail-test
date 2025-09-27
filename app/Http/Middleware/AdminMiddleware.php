<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {

        if (Auth::check() && Auth::user()->role_id === 'admin') {
            return $next($request);
        }

        return redirect('/')->with('error', 'Unauthorized access.'); // Or a specific admin login page
    }
}