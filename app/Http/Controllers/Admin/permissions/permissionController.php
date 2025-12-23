<?php

namespace App\Http\Controllers\Admin\permissions;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionsRequest;
use Illuminate\Database\Query\Builder;
use Spatie\Permission\Models\Permission;

class permissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //search 
        $permissions = Permission::when($request->globalSearch, function (Builder $query) use ($request) {
            $query->where('name', 'like', '%'. $request->globalSearch . '%');
        })->paginate(10);

        $models =config('app.models');
        $guards =config('app.guards');
        return view('admin.permission.permissionIndex', compact('models',
         'guards', 'permissions'));
    }
    
    public function create(){
        $permission = new Permission();
        $models =config('app.models');
        $guards =config('app.guards');
        return view('admin.permission.add',compact('models','guards','permission'));
    }

    public function store(PermissionsRequest $request)
    {
         //انشاء بيرمشن
        $permName = strtolower(class_basename($request->model) . '.' . $request->name);
        $permissions = Permission::firstOrCreate([
            'name' => $permName,
            'guard_name' => $request->guard,
            'description'=>$request->description
            
        ]);
        return redirect()->route('admin.permission.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $perm)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)

    {     
        $models =config('app.models');
        $guards =config('app.guards');
        return view('admin.permission.edit',compact( 'models','guards','permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( PermissionsRequest $request ,Permission $permission)
    {
         $permName = strtolower(class_basename($request->model) . '.' . $request->name);
         $permission->update([
         'name' => $permName,
          'guard_name' => $request->guard,
          'description'=>$request->description
        ]);
        return redirect()->route('admin.permission.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
       $permission->delete();
        return redirect()->route('admin.permission.index');
    }
}
