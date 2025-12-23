<?php

use App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\site\SiteProjectsController;
use App\Http\Controllers\web\WebUserController;

// الرابط اللي بيتوجه عليه عند الضغط على زر 


Route::get('verify-email/{guard}', [EmailVerificationController::class, 'verify'])->name('verification.verify')->where('guard', 'web|freelancer');

Route::authGuard('/', 'web', 'web');
Route::authGuard('freelancer', 'freelancer', 'freelancer');
Route::authGuard('admin', 'admin', 'admin', ['register' => false]);
Route::get('rediract', function () {return redirect()->route('web.login');})->name('rediract');


Route::get('con', function () {
    return view('auth.msgS');
})->name('conf');

Route::profileGuard('', 'web', 'web');
Route::profileGuard('freelancer', 'freelancer', 'freelancer');

// route project 
//freelancer -> get show project ,get show project details(offer),post store Proposal 

Route::prefix('freelancer/project')->middleware('authCheck:freelancer')->name('freelancer.')->group(function () {
    Route::controller(SiteProjectsController::class)->group(function () {
        Route::get('/', 'index')->name('projects')->defaults('guard', 'freelancer');
        Route::get('/{id}', 'projectDetails')->name('offer')->defaults('guard', 'freelancer');
        Route::get('add','addProject')->defaults('guard','web');
        Route::post('add','storeProjects')->defaults('guard','web');

        //route proposal 
        Route::prefix('proposal')->group(function () {
            Route::post('store', 'storeProposal')->name('proposal.store');
            Route::delete('/delete/{id}', 'deleteProposal')->name('proposal.delete');
        });
    });
});

//route web 
Route::name('web.')->middleware('authCheck:web')->group(function () {
    Route::prefix('dashboard')->name('dashboard.')
        ->controller(WebUserController::class)->group(function () {
            Route::get('project', 'index')->name('showMyProject');
            //  Route::get('project','store')->name('AddProject');
            //  Route::get('project','update')->name('UpdateProject');
        });
});
