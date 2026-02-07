<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Testing\Fluent\Concerns\Has;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {  //حظر للمستخدم 
        //abort_unless(auth()->guard('admin')->user()->can('users.view'),403);
        //    البحثثثث 
        $users = User::query()
            ->when($request->fullname, fn($q) => $q->where('fullname', 'like', "%{$request->fullname}%"))
            ->when($request->email, fn($q) => $q->where('email', 'like', "%{$request->email}%"))
            ->when($request->phone, fn($q) => $q->where('phone', 'like', "%{$request->phone}%"))
            ->when($request->country, fn($q) => $q->where('country', 'like', "%{$request->country}%"))
            ->get();
        return view('admin.Users.user', compact('users'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.Users.user', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->except(['_token', '_method', 'avatar']);

        $data['username'] = Str::random() . rand();
        $data['password'] = Hash::make(Str::random());

        $user =  User::create($data);

        // تخزين الصورة بعدد الحفظظظ 

        if ($request->hasFile('avatar')) {
            $path = Admin::UploadImage($request, 'user');
            $user->image()->create([
                'url' => $path
            ]);
        }

        return redirect()->route('admin.user.index')->with('success', 'تم الاضافة بنجاح');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {

        $data = $request->except(['_token', '_method', 'avatar']);

        $user->update($data);
        // الصورة القديمة 


        // optional -> لو مفيش صورة يرجع null
        //   $test= $request->hasFile('avatar');
        //   dd($test);
        if ($request->hasFile('avatar')) {
            $old_image = optional($user->image)->url;
            $path = Admin::UploadImage($request, 'user');
            if ($user->image) {
                $user->image()->update(['url' => $path]);
            } else {
                $user->image()->create(['url' => $path]);
            }
            if ($old_image) {
                // أفضل طريقة حذف الصور باستخدام Storage
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($old_image)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($old_image);
                }
            }
        }

        return redirect()->route('admin.user.index')->with('success', 'تم التعديل بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.user.index')->with('error', 'تم الحذف بنجاح');
    }
}
