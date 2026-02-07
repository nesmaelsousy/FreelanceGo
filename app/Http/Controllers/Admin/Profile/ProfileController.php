<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function profile_show(Admin $admin)
    {
        $admin = auth('admin')->user();
        return view('admin.profile', compact('admin'));
    }

    public function profile_save(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'password' => 'nullable|confirmed|min:8',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',

        ]);
        $data = $request->except(['_token', 'password', 'password_confirmation', 'avatar', '_method']);
        $admin = Auth::guard('admin')->user();
        dd($admin);

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }


        if ($request->hasFile('avatar')) {

            $file = $request->file('avatar');
            $admin_img = Admin::query()->where('id', $request->id)->first();
            $nameImage = 'FreelanceG_' . '_' . time() . '_' . rand() . $request->file('avatar')->getClientOriginalExtension();
            $path = $request->file('avatar')->storeAs('admins', $nameImage, 'public');
            $admin->image()->updateOrCreate(
                [], // الشرط لإعادة التحديث لو كانت موجودة
                ['url' => 'storage/' . $path]
            );
        }

        $admin->update($data);

        return redirect()->back();
    }

    function del_logo(Request $request): JsonResponse
    {
        $admin = Auth::guard('admin')->user();
        if ($admin->image && file_exists(public_path($admin->image->url))) {
            //وظيفتها: حذف ملف من النظام unlink حسب اللينك اللي بتعطيها ياه 
            unlink(public_path($admin->image->url));
        }
        $admin->image()->delete();
        return response()->json(['message' => 'logo deleted is done']);
    }
}
