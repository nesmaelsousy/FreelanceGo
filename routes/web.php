<?php

use App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\site\SiteProjectsController;
use App\Http\Controllers\web\WebUserController;
use App\Http\Controllers\web\project\ProjectController;

// الرابط اللي بيتوجه عليه عند الضغط على زر 


Route::get('verify-email/{guard}', [EmailVerificationController::class, 'verify'])
    ->name('verification.verify.guard')->where('guard', 'web|freelancer');

Route::authGuard('', 'web', 'web');
Route::authGuard('freelancer', 'freelancer', 'freelancer');
Route::authGuard('admin', 'admin', 'admin', ['register' => false]);

Route::get('con', function () {
    return view('auth.msgS');
})->name('conf');

// route project 
//freelancer -> get show project ,get show project details(offer),post store Proposal 
Route::prefix('freelancer')->group(function () {
    Route::prefix('dashboard')->middleware(['AuthGuard:freelancer', 'verification:freelancer'])->name('freelancer.')->group(function () {
        Route::get('profile', [LoginController::class, 'dashboard'])->name('dashboard')
            ->defaults('guard', 'freelancer');
        Route::put('update/{id}', [WebUserController::class, 'updateProfile'])->name('profile.update')->defaults('guard', 'freelancer');;
        //freelancer project 
        Route::controller(SiteProjectsController::class)->group(function () {
            Route::get('/', 'index')->name('projects')->defaults('guard', 'freelancer');
            Route::get('/{id}', 'projectDetails')->name('offer')->defaults('guard', 'freelancer');
            //route proposal 
            Route::prefix('proposal')->group(function () {
                Route::post('store', 'storeProposal')->name('proposal.store');
                Route::delete('/delete/{id}', 'deleteProposal')->name('proposal.delete');
            });
        });
    });
});
//route web 
Route::prefix('dashboard')->middleware(['AuthGuard:web', 'verification:web'])->name('web.')->group(function () {
    Route::get('profile', [LoginController::class, 'dashboard'])->name('dashboard')
        ->defaults('guard', 'web');
    Route::put('update/{id}', [WebUserController::class, 'updateProfile'])->name('profile.update')->defaults('guard', 'web');;
    // show project 
    Route::get('project', [SiteProjectsController::class, 'index'])->name('projects')->defaults('guard', 'web');

    Route::controller(ProjectController::class)->group(function () {
        Route::get('MyProject', 'index')->name('MyProject')->defaults('guard', 'web');
        Route::post('MyProject', 'storeProjects')->name('addProject')->defaults('guard', 'web');
        Route::put('MyProject/{id}', 'UpdateProject')->name('UpdateProject')->defaults('guard', 'web');
        Route::delete('MyProject/{id}', 'deleteProject')->name('deleteProject')->defaults('guard', 'web');
        Route::get('project/{id}', 'projectDetails')->name('projectDetails')->defaults('guard', 'web');
        Route::get('notification','IndexNotification')->name('notifications')->defaults('guard','web');
    });
});
