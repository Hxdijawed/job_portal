<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::prefix('account')->group(function () {

        Route::middleware('RedirectIfAuthenticated')->group(function () {
            Route::controller(AccountController::class)->group(function () {
                Route::get('register', 'registration')->name('account.registration');
                Route::post('process-register', 'processRegistration')->name('account.processRegistration');
                Route::post('authenticate', 'authenticate')->name('account.authenticate');
                Route::get('login', 'login')->name('account.login');
            });
        });
        Route::middleware('Authenticated')->group(function () {
            Route::controller(AccountController::class)->group(function () {
                Route::get('profile', 'profile')->name('account.profile');
                Route::put('update-profile', 'updateProfile')->name('account.updateProfile');
                Route::post('update-profile-pic', 'updateProfilePic')->name('account.updateProfilePic');
                Route::get('logout', 'logout')->name('account.logout');

                Route::get('create-job', 'createJob')->name('account.create-job');
            });
        });
});
