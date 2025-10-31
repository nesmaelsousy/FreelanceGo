<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;

// الرابط اللي بيتوجه عليه عند الضغط على زر 
Route::get('verify-email/{guard}',[EmailVerificationController::class,'verify'])->name('verification.verify')->where('guard','web|freelancer');
//admin route
Route::prefix('admin/')->name('admin.')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('login', 'index')->name('login')->defaults('guard', 'admin');
        Route::post('login',  'login')->name('login.submit')->defaults('guard', 'admin');
        Route::get('dashboard','dashboard')->name('dashboard')
        ->defaults('guard', 'admin');
    });

  
});

//freelancer rout 
Route::prefix('freelancer/')->name('freelancer.')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('login', 'index')->name('login')->defaults('guard', 'freelancer');
        Route::post('login', 'login')->name('login.submit')->defaults('guard', 'freelancer');
        Route::get('register', 'indexRegister')->name('register')->defaults('guard', 'freelancer');
        Route::post('register', 'register')->name('register.submit')->defaults('guard', 'freelancer');
          Route::get('dashboard','dashboard')->name('dashboard')->defaults('guard', 'freelancer');
    });
    
});

//user route 
Route::controller(LoginController::class)->group(function () {
    Route::get('login', 'index')->name('web.login')->defaults('guard', 'web');
    Route::post('login','login')->name('web.login.submit')->defaults('guard', 'web');
      Route::get('register', 'indexRegister')->name('web.register')->defaults('guard', 'web');
    Route::post('register', 'register')->name('web.register.submit')->defaults('guard', 'web');
      Route::get('dashboard','dashboard')->name('dashboard')->defaults('guard', 'web');
});

