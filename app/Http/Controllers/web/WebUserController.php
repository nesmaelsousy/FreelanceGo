<?php

namespace App\Http\Controllers\web;

use App\Models\Freelancer;
use App\Models\image;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;

class WebUserController extends Controller
{
  function index(Request $request)
  {
    $guard = $request->route('guard'); 
    dd($guard); 
    
    $projects = Project::all();
    return view('web.projects.project', compact('guard','projects'));
  }
 

  function updateProfile(ProfileRequest $request, $id)
  {
    $guard = $request->route('guard');
    $user = Auth()->guard($guard)->user();
    $provider = config("auth.guards.$guard.provider");
    $classModel = config("auth.providers.$provider.model");
    if ($user->id != $id) {
      return 'انت لست مؤهل ';
    }

    //  store image avatar 
    if ($request->hasFile('avatar')) {
      $imageName = 'freelanceGo_' . time() . '_' . rand() . $request->file('avatar')
        ->getClientOriginalExtension();
      if ($guard == 'freelancer') {
        $path_avatar = $request->file('avatar')->storeAs('freelancer', $imageName, 'public');
      } else {
        $path_avatar = $request->file('avatar')->storeAs('web', $imageName, 'public');
      }
      //  dd($path_avatar);

      $user->image()->updateOrCreate(
        [], // الشرط لإعادة التحديث لو كانت موجودة
        ['url' => $path_avatar]
      );
    }

    $data = [
      'fullname' => $request->fullname,
      'username' => $request->username,
      'phone' => $request->phone,
      'country' => $request->country,
      'bio' => $request->bio,
    ];
    $user->update($data);

    return redirect()->route($guard . '.dashboard', $user->id);
  }
  
}
