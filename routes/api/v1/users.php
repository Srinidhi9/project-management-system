<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Client\TokensController;
use App\Http\Controllers\Api\Client\AuthController;
use App\Http\Controllers\Api\UserAuth\TwoFactorController;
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

    Route::post('/get-client-tokens', [TokensController::class, 'index']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('/refresh-token', [AuthController::class, 'refreshToken']);

    Route::post('enable/{id}', [TwoFactorController::class, 'store']);
    Route::get('QRCode/{id}', [TwoFactorController::class, 'show']);
    Route::get('recoveryCodes/{id}', [TwoFactorController::class, 'index']);
    Route::delete('disable/{id}', [TwoFactorController::class, 'destroy']);

});

Route::group(['middleware' => ['auth:api'], 'prefix' => 'user'],function(){
    Route::post('passwordConfirmation/{id}', [TwoFactorController::class, 'passwordConfirmation']);
});