<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        
        if (Auth::check() && Auth::user()->role_id === 'candidate') {
            return $next($request);
        }

        return redirect('/')->with('error', 'Unauthorized access.'); // Or a specific client login page
    }
}
