<?php

use Dom\Text;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FreelancerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\permissions\permissionController;
use App\Http\Controllers\Admin\Profile\ProfileController;
use App\Http\Controllers\Admin\Role\RoleController;
use App\Http\Controllers\Admin\Text\TextController;

Route::middleware('AuthGuard:admin')->prefix('admin')->name('admin.')->group(function(){
Route::resource('user', UserController::class);   
Route::resource('freelancer', FreelancerController::class);
Route::resource('permission',permissionController::class);
Route::resource('role',RoleController::class);
Route::get('/profile',[ProfileController::class,'profile_show'])->name('profile');
Route::put('/profile',[ProfileController::class,'profile_save'])->name('profile.submit');
Route::get('deleteImage',[ProfileController::class,'del_logo']);
});
// message
Route::middleware('AuthGuard:admin')->prefix('message')->name('message.')->group(function(){
 Route::post('ToUsers',[TextController::class,'submitUser'])->name('submitToUser');
 Route::post('ToFreelancers',[TextController::class,'submitFreelancer'])->name('submitToFreelance');

});
