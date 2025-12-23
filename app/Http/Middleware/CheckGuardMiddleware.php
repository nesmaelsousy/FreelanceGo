<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckGuardMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,  $guard): Response
    {
        dd(Auth::check());
        if (!Auth::guard($guard)->check()) {

            //dd(Auth::guard($guard)->check());
            //dd(1);
            return redirect()->route($guard . '.login');
        }
        return $next($request);
    }
}
