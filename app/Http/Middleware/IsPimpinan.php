<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsPimpinan
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && (auth()->user()->isPimpinan() || auth()->user()->isAdmin())) {
            return $next($request);
        }

        return redirect()->route('login')->with('error', 'Akses ditolak! Anda harus masuk sebagai Pimpinan atau Admin.');
    }
}
