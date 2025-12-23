<?php

namespace App\Providers;

use App\Events\MessageRequested;
use App\Listeners\SendMessageMail;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\web\WebUserController;
use App\Http\Controllers\web\project\ProjectController;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Event::listen(
            MessageRequested::class,
            SendMessageMail::class
        );

        Schema::defaultStringLength(191);
        Schema::defaultStringLength(125);


        Route::macro('authGuard', function (
            string $prefix,
            string $name,
            string $guard,
            array $options = []
        ) {
            Route::prefix($prefix)->controller(LoginController::class)
                ->name($name . '.')->group(function () use ($guard, $options) {
                    Route::middleware('guest:' . $guard)->group(function () use ($guard, $options) {
                        Route::get('login', 'index')->name('login')->defaults('guard', $guard);
                        Route::post('login', 'login')->name('login.submit')->defaults('guard', $guard);

                        if (!isset($options['register']) || $options['register'] !== false) {
                            Route::get('register', 'indexRegister')->name('register')->defaults('guard', $guard);
                            Route::post('register', 'register')->name('register.submit')->defaults('guard', $guard);
                        }

                        Route::get('forgetPassword', 'indexForgetPassword')->name('forget')
                            ->defaults('guard', $guard);
                        Route::post('forgetPassword', 'ForgetPassword')->name('forgetPassword.submit')
                            ->defaults('guard', $guard);
                        Route::get('resetPassword/{token}', 'indexResetPassword')->name('Reset-password')
                            ->defaults('guard', $guard);
                        Route::post('resetPassword', 'resetPassword')->name('Reset-password.submit')
                            ->defaults('guard', $guard);
                        Route::get('confirmation', 'indexConfirmation')->name('confirmation');
                    });
                    Route::middleware(['authCheck:' . $guard, 'verified.guard:' . $guard])->group(function () use ($guard) {
                        Route::get('dashboard', [LoginController::class, 'dashboard'])->name('dashboard')
                            ->defaults('guard', $guard);
                        Route::post('logout', [LogoutController::class, 'logout'])->name('logout')->defaults('guard', $guard);
                        Route::get('msg', [LoginController::class, 'message'])->name('messageEmail');
                    });
                });
        });


        Route::macro('profileGuard', function (
            string $prefix,
            string $name,
            string $guard,

        ) {

            Route::prefix($prefix)->name($name . '.')->controller(WebUserController::class)->middleware(['verified.guard:' . $guard, 'authCheck:' . $guard])->group(function () use ($guard) {
                Route::put('update/{id}', 'updateProfile')->name('profile.update')
                    ->defaults('guard', $guard);
            });
            Route::resource('projects', ProjectController::class);
        });
    }
}
