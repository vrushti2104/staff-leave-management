<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleImpersonation
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if admin is impersonating someone
        if (session()->has('impersonate_id')) {
            auth()->loginUsingId(session()->get('impersonate_id'));
        }

        return $next($request);
    }
}
