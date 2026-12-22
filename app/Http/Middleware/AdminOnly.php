<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isKasir()) {
            if ($request->expectsJson()) {
                abort(403, 'Hanya untuk admin.');
            }

            return redirect()->route('pos.index')->with('error', 'Menu itu hanya untuk admin.');
        }

        return $next($request);
    }
}
