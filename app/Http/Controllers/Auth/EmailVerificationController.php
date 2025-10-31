<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, $guard)
    {
        $token = $request->query('token');
        $provider = config("auth.guards.$guard.provider");
        $classModel = config("auth.providers.$provider.model");
        // token انتهاء ال  
        $user = $classModel::where('verification_token', $token)->first();
        $sendAt=Carbon::parse($user->verification_token_send_at);

        if(Carbon::now()->diffInHours($sendAt)>24){
            return 'هذا الرابط منتهي';
        }

        //update 
        $user->update([
            'email_verified_at' => now(),
            'verification_token' => null,
            'verification_token_send_at' => null,

        ]);

        return ' دنن يباشااا';
    }
}
