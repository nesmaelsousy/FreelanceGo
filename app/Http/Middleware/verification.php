<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class verification
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $guard): Response
    {
        $user = Auth::guard($guard)->user();
        if (!$user) {
            return redirect()->route($guard . ".login")->with("error", "You are not authorized to access this page");
        }
        // if (is_null($user->email_verified_at)) {
        //     return redirect()->route($guard . '.' . 'confirmation');
        // }
        return $next($request);
    }
}
