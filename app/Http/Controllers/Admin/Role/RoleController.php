<?php

namespace App\Http\Controllers\Admin\Role;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guards = config('app.guards');
        $permissions = Permission::all()->groupBy('guard_name');
        return view('admin.Role.roleIndex', compact('guards', 'permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $role = Role::firstOrCreate([
            'name' => $request->name,
            'guard_name' => $request->guard,
        ]);
        //ربط الدور بالصلاحيات 
        foreach ($request->permissions as $perm) {
            //ه بشرط ان يكون يساوي البيرم وهيرحعه اول واحد  id   ان هيبحت على اسم ال  
            $Permission = Permission::query()->where('id', $perm)->first();
            $role->givePermissionTo($Permission);

            ///////////////////////////////////////////بدي اعمل الشرط انه ممنوع ياخد الخطأ اللي طلعلي بس اخترت تو جارد ل رول وحدة 
        }

        return redirect()->route('admin.role.index');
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
