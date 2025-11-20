<?php

namespace App\Http\Controllers\Admin;

use App\Models\Freelancer;
use App\Models\skill;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexUser(Request $request)
    {
        $guard=$request->route('guard');
        //حظر للمستخدم 
       abort_unless(auth()->guard('admin')->user()->can('users.view'),403);
       $users=User::all(); 
       return view('admin.user',compact('users','guard'));
    }
    public function indexFreelancer()
    {
       $freelancers = Freelancer::with('skills')->latest()->get();
       return view('admin.freelancers',compact('freelancers'));
    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
