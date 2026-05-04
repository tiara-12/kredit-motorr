<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceReadOnly
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->isCeo()) {
            if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) {
                return back()->with('error', 'Role CEO hanya memiliki akses baca (Read-only).');
            }
        }

        return $next($request);
    }
}
