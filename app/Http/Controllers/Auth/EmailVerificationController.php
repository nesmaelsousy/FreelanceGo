<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, $guard)
    {
        // استخراج التوكن من رابط التحقق (من الـ URL)

        $token = $request->query('token');
        // جلب اسم الـ provider المرتبط بالـ guard المرسل (مثل: users أو admins)

        $provider = config("auth.guards.$guard.provider");
        // جلب اسم الموديل المرتبط بهذا الـ provider (مثل: App\Models\User)

        $classModel = config("auth.providers.$provider.model");
        // البحث عن المستخدم الذي يحمل نفس رمز التحقق (token)

        $user = $classModel::where('verification_token', $token)->first();
        // تحويل وقت إرسال التوكن إلى كائن وقت باستخدام Carbon

        $sendAt = Carbon::parse($user->verification_token_send_at);
        // التحقق إذا مر أكثر من 24 ساعة على إرسال الرابط (انتهاء صلاحية الرابط)

        if (Carbon::now()->diffInHours($sendAt) > 24) {
            return 'هذا الرابط منتهي';
        }

        // تحديث بيانات المستخدم عند التحقق بنجاح:
        // - وضع وقت التحقق الحالي
        // - حذف التوكن ووقت الإرسال لأنهما لم يعودا ضروريين

        $user->update([
            'email_verified_at' => now(),
            'verification_token' => null,
            'verification_token_send_at' => null,

        ]);

        return view('auth.msgS');
    }
}
