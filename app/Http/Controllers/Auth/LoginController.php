<?php

namespace App\Http\Controllers\Auth;

use App\Models\Freelancer;
use App\Models\skill;
use App\Models\User;
use App\Notifications\VerifEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $guard = $request->route('guard');
        return view('auth.login', compact('guard'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function login(Request $request)
    {
        $guard = $request->route('guard');
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string']
        ]);
        //   بتعمل شغلتين attempt  دالة
        //1 - تفحص الداتا 
        //2- filled بتطول الجلسة شوي 
        if (Auth::guard($guard)->attempt($data, $request->filled('remember'))) {
            return redirect()->route("{$guard}.dashboard");
        }

        return redirect()->back();
    }

    public function indexRegister(Request $request)
    {
        $guard = $request->route('guard');
        $skills = skill::all();
        return view('auth.register', compact('guard', 'skills'));
    }

    public function register(Request $request)
    {

        $guard = $request->route('guard');
        // dd($request->all());
        $provider = config("auth.guards.$guard.provider");
        $classModel = config("auth.providers.$provider.model");
        $path_img = $request->file('idUpload')->store('uploads/ids', 'public');
        $path_self = $request->file('selfieUpload')->store('uploads/selfies', 'public');
        $token = Str::random();

        $data = [
            'name' => $request->fullname,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'bio' => $request->bio,
            'id_img' => $path_img,
            'self_img' => $path_self,
            'verification_token' => $token,
            'verification_token_send_at' => now(),
        ];

        if ($classModel == Freelancer::class) {
            $data['experience'] = $request->experience;
        }
        $user = $classModel::create($data);
        if ($classModel == Freelancer::class) {
            $user->skills()->attach($request->skills);
        }
        
        //هان لازم يكون الترتيب المتغيرات نفس ترتيبهم في الكونستركتور
        $user->notify(new VerifEmailNotification($token, $guard));
        // return redirect()->route($guard . '.login');
        return 'تم ارسال اشعار بنجاح ';
    }


    public function dashboard(Request $request)
    {
        $guard = $request->route('guard');
        return view($guard . '.dashboard',compact('guard'));
    }
     
     public function indexConfirmation(Request $request){
         $guard = $request->route('guard');
        return view('auth.confirmation',compact('guard'));
    }

    public function indexForgetPassword(Request $request)
    {
        $guard = $request->route('guard');
        return view('auth.forget-password', compact('guard'));
    }

    public function ForgetPassword(Request $request)
    {
        $guard = $request->route('guard');
        $data = $request->validate(['email' => 'required']);
    // $broker => إرسال روابط إعادة تعيين كلمة المرور و التحقق منها و تحديث كلمة السر للمستخدمين حسب الـ guard.
        $broker = $this->getPasswordBroker($guard);
        // هذا السطر ببساطة يقوم بـ إرسال رابط إعادة تعيين كلمة المرور إلى الإيميل باستخدام الـ Password Broker المحدد.
        $status = Password::broker($broker)->sendResetLink(
    $request->only('email')
        );
        return $status === Password::RESET_LINK_SENT
            ? redirect()->route("$guard.confirmation")->with(['status' => _($status)])
            : back()->withErrors(['email' => _($status)]);
    }

    function indexResetPassword(Request $request, $token = null)
    {
        $guard = $request->route('guard');
        $email = $request->query('email');
        return view('auth.reset-password', compact('token', 'guard', 'email'));
    }

    function resetPassword(Request $request)
    {
        $guard = $request->route('guard');
     
        $request->validate([
            'password' => [
                'required',
                'min:8',
                'string',
                'confirmed'
            ]
        ]);
        $broker = $this->getPasswordBroker($guard);
        $status = Password::broker($broker)->reset(
           

            $request->only('email','password','password_confirmation','token'),
            function($user,$password){
                $user->password=Hash::make($password);
                $user->save();
            }

        );
         
        return $status === Password::PASSWORD_RESET
        ? redirect()->route("$guard.login")->with('status',__($status))
        :back()->withErrors(['email'=>[__($status)]]);

    }

    // Add getPasswordBroker() method to return password broker based on guard type
     
    protected function getPasswordBroker($guard)
    {
        return match ($guard) {
            'admin' => 'admins',
            'freelancer' => 'freelancers',
            default => 'users'
        };
    }
   

}
