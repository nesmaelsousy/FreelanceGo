<?php

namespace App\Http\Controllers\Admin;

use App\Models\Freelancer;
use App\Models\skill;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Hash;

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
    
    abort_unless(auth()->guard('admin')->user()->can('user.view'), 403);

     $freelancers = Freelancer::with('skills')
    ->when($request->fullname, fn($q) => $q->where('fullname', 'like', "%{$request->fullname}%"))
    ->when($request->email, fn($q) => $q->where('email', 'like', "%{$request->email}%"))
    ->when($request->phone, fn($q) => $q->where('phone', 'like', "%{$request->phone}%"))
    ->when($request->country, fn($q) => $q->where('country', 'like', "%{$request->country}%"))
    ->get();  
     
        $experiences = (new Freelancer)->getExperienceOptions();
        $skills=skill::all();
     
        return view('admin.freelancers.freelancer', compact(
        'freelancers','experiences','skills'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

       abort_unless(auth()->guard('admin')->user()->can('user.view'), 403);

       // التأكد كم صورة توثيق الهوية 
        if (!$request->hasFile('id_img')) {
             return back()->withErrors(['id_img' => 'يرجى رفع صورة الهوية']);   
        } 
        if (!$request->hasFile('self_img')) {
            return back()->withErrors(['self_img' => 'يرجى رفع صورة الهوية']);      
        } 
        $path_img = $request->file('id_img')->store('uploads/ids', 'public');
        $path_self = $request->file('self_img')->store('uploads/selfies', 'public');

     $username = Str::random() . rand();
     $password = Str::random();
     $data=[
            'id_img'=>$path_img,
            'self_img'=>$path_self,
            'fullname'=>$request->fullname,
            'username'=>$username,
            'email'=>$request->email,
            'bio'=>$request->bio,
            'password'=>Hash::make($password),
            'phone'=>$request->phone,
            'experience'=>$request->experience,
            'country'=>$request->country
     ];
     $freelancer= Freelancer::create($data);

     //skills store
    if ($request->skills) {
        $freelancer->skills()->attach($request->skills);
    }
    // رفع صورة الافتار لو كانت موجودة 
    if($request->hasFile('avatar')){
        $file = $request->file('avatar');
        $imgFreelanceName = 'freelancer_.'.time().'_'.rand().$file->getClientOriginalExtension();
        $path = $file->storeAs('freelancer', $imgFreelanceName, 'public');
        $freelancer->image()->create(
            ['url' => 'storage/' . $path]);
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
    public function edit()
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Freelancer $freelancer)
    {
        abort_unless(auth()->guard('admin')->user()->can('user.update'), 403);
        $freelancer->update([
            'fullname'=> $request->fullname,
            'experience'=>$request->experience,         
        ]);
        //sync اخر تحديث
        $freelancer->skills()->sync($request->skills);
         return redirect()->route('admin.freelancer.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Freelancer $freelancer)
    {
        abort_unless(auth()->guard('admin')->user()->can('user.delete'), 403);
         $freelancer->delete();
         return redirect()->route('admin.freelancer.index');
    }
}
