<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next)
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'ACCESS DENIED. ADMINS ONLY.');
    }

    return $next($request);
} 
}
