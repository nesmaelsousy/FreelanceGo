<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Role\RoleController;
use App\Http\Controllers\Admin\permissions\permissionController;

Route::prefix('admin')->name('admin.')->group(function(){
Route::get('users',[UserController::class, 'indexUser'])->name('show-TableUser');
Route::get('freelancers',[UserController::class, 'indexFreelancer'])
->name('show-TableFreelance');
Route::resource('permission',permissionController::class);
 Route::resource('role',RoleController::class);
});
