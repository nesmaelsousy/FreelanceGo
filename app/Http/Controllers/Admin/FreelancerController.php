<?php

namespace App\Http\Controllers\Admin;

use App\Models\Freelancer;
use App\Models\skill;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class FreelancerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    ///
    // أضيفي هذا الكود في FreelancerController@index

    ///
    public function index(Request $request)
    {
        $user = auth()->guard('admin')->user();

        // abort_unless(auth()->guard('admin')->user()->can('user.view'), 403);

        $freelancers = Freelancer::with('skills')
            ->when($request->fullname, fn($q) => $q->where('fullname', 'like', "%{$request->fullname}%"))
            ->when($request->email, fn($q) => $q->where('email', 'like', "%{$request->email}%"))
            ->when($request->phone, fn($q) => $q->where('phone', 'like', "%{$request->phone}%"))
            ->when($request->country, fn($q) => $q->where('country', 'like', "%{$request->country}%"))
            ->get();

        $experiences = (new Freelancer)->getExperienceOptions();
        $skills = skill::all();

        return view('admin.freelancers.freelancer', compact(
            'freelancers',
            'experiences',
            'skills'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        //  abort_unless(auth()->guard('admin')->user()->can('user.view'), 403);




        $username = Str::random() . rand();
        $password = Str::random();
        $data = [

            'fullname' => $request->fullname,
            'username' => $username,
            'email' => $request->email,
            'bio' => $request->bio,
            'password' => Hash::make($password),
            'phone' => $request->phone,
            'experience' => $request->experience,
            'country' => $request->country
        ];
        $freelancer = Freelancer::create($data);

        //skills store
        if ($request->skills) {
            $freelancer->skills()->attach($request->skills);
        }
        // رفع صورة الافتار لو كانت موجودة 
        if ($request->hasFile('avatar')) {
            $path = Admin::UploadImage($request, 'freelancer');
            $freelancer->image()->create([
                'url' => $path
            ]);
        }


        return redirect()->route('admin.freelancer.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit() {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Freelancer $freelancer)
    {
        // abort_unless(auth()->guard('admin')->user()->can('user.update'), 403);
        $freelancer->update([
            'fullname' => $request->fullname,
            'experience' => $request->experience,
        ]);
        //sync اخر تحديث
        $freelancer->skills()->sync($request->skills);
        $old_image = optional($freelancer->image)->url;
        // dd($old_image);
          $path = Admin::UploadImage($request, 'freelancer');
        dd($path);
        if ($request->hasFile('avatar')) {
          
       
            if ($freelancer->image) {
                $freelancer->image()->update(['url' => $path]);
            } else {
                $freelancer->image()->create(['url' => $path]);
            }
            if ($old_image) {
                // أفضل طريقة حذف الصور باستخدام Storage
                if (Storage::disk('public')->exists($old_image)) {
                    Storage::disk('public')->delete($old_image);
                }
            }
        }
        return redirect()->route('admin.freelancer.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Freelancer $freelancer)
    {
        //  abort_unless(auth()->guard('admin')->user()->can('user.delete'), 403);
        $freelancer->delete();
        return redirect()->route('admin.freelancer.index');
    }
}
