<?php

namespace App\Http\Controllers\Auth;

use Exception;
use Throwable;
use App\Models\Admin;
use App\Models\Freelancer;
use App\Models\freelancer_skill;
use App\Models\image;
use App\Models\skill;
use App\Models\User;
use App\Notifications\VerifEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use League\CommonMark\Node\Query;
use Symfony\Component\Mime\Message;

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
        //dd($guard);
        $table = config("auth.guards.$guard.provider");
        $request->validate([
            //exists:{$table},email -> الايميل اللي ادخله موجود فعلا في تيبل الجارد و داخل كولوم الايميل
            'email' => "required|email|exists:{$table},email",
            'password' => "required|string"
        ]);
        $data = $request->only('email', 'password');
        //   بتعمل شغلتين attempt  دالة
        //1 - تفحص الداتا 
        //2- filled بتطول الجلسة شوي 
       
        try {
       

            if (Auth::guard($guard)->attempt($data, $request->filled('remember'))) { 
                return redirect()->route($guard.'.dashboard');
            } else {
                return back()->withErrors([
                    'email' => 'بيانات الدخول غير صحيحة'
                ]);
            }
        } catch (Exception $e) {
            return back()->withErrors(['error' => 
            ' يوجد خطأ غير متوقع في عملية تسجيل الدخول '. $e->getMessage()]);
        }
    }

    public function indexRegister(Request $request)
    {
        $guard = $request->route('guard');
        $skills = skill::all();
        return view('auth.register', compact('guard', 'skills'));
    }


    public function register(Request $request)
    {
        //  dd($request->all());
        $guard = $request->route('guard');
        $provider = config("auth.guards.$guard.provider");
        $classModel = config("auth.providers.$provider.model");


        if ($request->hasFile('idUpload')) {
            $path_img = $request->file('idUpload')->store('uploads/ids', 'public');
        } else {
            return back()->withErrors(['idUpload' => 'يرجى رفع صورة الهوية']);
        }
        if ($request->hasFile('selfieUpload')) {
            $path_self = $request->file('selfieUpload')->store('uploads/selfies', 'public');
        } else {
            return back()->withErrors(['selfieUpload' => 'يرجى رفع صورة الهوية']);
        }
        $request->validate([
            'fullname' => 'required|string|min:8|max:30',
            'email' => 'required|email|ends_with:@gmail.com',
            'password' => 'required|min:8|confirmed',
            'bio' => 'nullable|string',
            'idUpload' => 'required|file',
            'selfieUpload' => 'required|file',

        ]);
        if ($guard == 'freelancer') {
            $request->validate([
                'skills' => 'required|array|min:1',
                // معناها كل عنصر داخل السكيلز <<<  skill.*
                'skills.*' => 'required|string|exists:skills,id',
                'experience' => 'required|string'
            ]);
        }

        try {
            // بدأت العملية 
            DB::beginTransaction();

            $token = Str::random();
            $username = Str::random() . rand();
            $data = [
                'fullname' => $request->fullname,
                'username' => $username . $request->fullname,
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
            // if($guard == 'freelancer'){
            //     foreach($request->skills as $skill){
            //         freelancer_skill::create([
            //          'freelancer_id'=>$user->id,
            //          'skill_id'=>$skill->id
            //         ]);
            //     }
            // }
            // طالما عندي علاقة  ماني تو ماني اسهل وانضف  attach  بستخدم  relation بدل مع اعمل اضافة يدوية منا عاملة   
            if ($classModel == Freelancer::class) {
                $user->skills()->attach($request->skills);
            }
            //هان لازم يكون الترتيب المتغيرات نفس ترتيبهم في الكونستركتور
            $user->notify(new VerifEmailNotification($token, $guard));

            DB::commit();   // تأكيد انه العملية تمت بنجاح 

        } catch (Throwable $e) {
            // تراجع عن اخر عملية صارت 
            DB::rollBack();
            return 'يوجد خطأ غير متوقع' . $e->getMessage();
        }
        return redirect()->route($guard . '.login');
    }


    public function dashboard(Request $request)
    {
        $guard = $request->route('guard');
        $user = auth()->guard($guard)->user();
      
        return view($guard .'.dashboard', compact('guard', 'user'));
    }

    public function indexConfirmation(Request $request)
    {
        $guard = $request->route('guard');
        return view('auth.confirmation', compact('guard'));
    }

    public function indexForgetPassword(Request $request)
    {
        $guard = $request->route('guard');
        return view('auth.forget-password', compact('guard'));
    }

    public function ForgetPassword(Request $request)
    {
        $guard = $request->route('guard');
        $table = config("auth.guards.$guard.provider");
        $data = $request->validate(['email' => "required|exists:{$table},email"]);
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
            'password' => ['required', 'min:8', 'string', 'confirmed', 'ends_with:@gmail.com']
        ]);
        $broker = $this->getPasswordBroker($guard);
        $status = Password::broker($broker)->reset(

            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }

        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route("$guard.login")->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    // Add getPasswordBroker() method to return password broker based on guard type

    protected function getPasswordBroker($guard)
    {
        return match ($guard) {
            'admin' => 'admins',
            'freelancer' => 'freelancers',
            'web' => 'users'
        };
    }
}
