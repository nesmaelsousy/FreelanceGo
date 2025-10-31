<?php

namespace App\Http\Controllers\Auth;

use App\Models\Freelancer;
use App\Models\skill;
use App\Models\User;
use App\Notifications\VerifEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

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
        $token=Str::random();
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
        $user->notify(new VerifEmailNotification($token,$guard));
       





        // return redirect()->route($guard . '.login');
        return 'تم ارسال اشعار بنجاح ';
    }


    public function dashboard(Request $request)
    {
        $guard = $request->route('guard');
        return view($guard.'.dashboard');
    }

}
