<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;

// الرابط اللي بيتوجه عليه عند الضغط على زر 


Route::get('verify-email/{guard}',[EmailVerificationController::class,'verify'])->name('verification.verify')->where('guard','web|freelancer');

Route::authGuard('','web','web');
Route::authGuard('freelancer','freelancer','freelancer');
Route::authGuard('admin','admin','admin',['register'=>false]);
Route::get('con',function(){
    return 'بريدك يا شاطر ';
})->name('conf');
