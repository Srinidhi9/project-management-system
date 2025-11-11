<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Client\TokensController;
use App\Http\Controllers\Api\Client\AuthController;
use App\Http\Controllers\Api\UserAuth\TwoFactorController;
use App\Http\Controllers\Api\UserAuth\AdminRegisterController;
use App\Http\Controllers\Api\UserAuth\UserController;

/*
|--------------------------------------------------------------------------
| API Routes for User
|--------------------------------------------------------------------------
| The user - Registration, Login, Update the details of user
| Password confirmation of user
| Two-Factor Authentication
|
*/


Route::prefix('user')->group(function () {


    Route::post('/login', [AuthController::class, 'login'])->name('user.login');

    Route::post('/register', [AdminRegisterController::class, 'register'])->middleware('auth:api')->name('user.register');

    Route::post('passwordConfirmation/{id}', [TwoFactorController::class, 'passwordConfirmation'])->name('password-confirm');




});



Route::group(['middleware' => ['auth:api']], function () {

    Route::get('users', [UserController::class, 'index'])->name('users.index');

    Route::get('user/profile', [UserController::class, 'getUserProfile'])->name('users.profile');

    Route::get('user/{id}', [UserController::class, 'show'])->name('users.show');

    Route::delete('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::post('user/personal/{id}', [UserController::class, 'updatePersonal'])->name('users.update');

    Route::post('/user/{id}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');

    Route::post('/logout', [AuthController::class, 'logout'])->name('user.logout');


    Route::group(['prefix' => 'twoFactorAuth'], function () {

        Route::post('enable', [TwoFactorController::class, 'store'])->name('2FA.enable');

        Route::get('QRCode', [TwoFactorController::class, 'show'])->name('2FA.qrCode');

        Route::get('recoveryCodes', [TwoFactorController::class, 'index'])->name('2FA.recoveryCodes');

        Route::delete('disable', [TwoFactorController::class, 'destroy'])->name('2FA.disable');

    });

});

