<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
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
       return view('admin.Users.user',compact('users'));

    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $users= User::all();
       return view('admin.Users.user',compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     $username = Str::random() . rand();
     $password = Str::random();

        User::create([
            'id_img'=>$request->id_img,
            'self_img'=>$request->self_img,
            'fullname'=>$request->fullname,
            'username'=>$username,
            'email'=>$request->email,
            'bio'=>$request->bio,
            'password'=>Hash::make($password),
            'phone'=>$request->phone,
            'country'=>$request->country
        ]);
        
        return redirect()->route('admin.user.index');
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
        $user->update([
            'fullname'=>$request->fullname,
            'bio'=>$request->bio,
            'bio'=>$request->bio,
            'bio'=>$request->bio,
        ]);
        return redirect()->route('admin.user.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
       $user->delete();
       return redirect()->route('admin.user.index');
    }
}
