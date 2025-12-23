<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class EmailVerifiedByGuard
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,  $guard): Response
    {
        // dd($guard);
        $user = Auth::guard($guard)->user();
        // حالة لو اليوزر مش عامل تسجيل دخول 

        if (!$user) {
            return redirect()->route($guard . '.login')->with('error', 'انت غير مؤهل للدخول');
        }
        //email_verified_at ==nul ---> اليوزر هاد متحقق منه ام لا 
        if (is_null($user->email_verified_at)) {
            return redirect()->route($guard . '.' . 'confirmation');
        }

        return $next($request);
    }
}
