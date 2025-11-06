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

    Route::post('/get-client-tokens', [TokensController::class, 'index']);

    Route::post('register',[AdminRegisterController::class, 'register'])->middleware('auth:api', 'role:api,1');

    Route::post('/login', [AuthController::class, 'login']);

    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
    
    Route::post('/refresh-token', [AuthController::class, 'refreshToken']);


});

Route::group(['middleware' => ['auth:api'], 'prefix' => 'user'],function(){

    Route::post('enable', [TwoFactorController::class, 'store']);

    Route::get('QRCode', [TwoFactorController::class, 'show']);

    Route::get('recoveryCodes', [TwoFactorController::class, 'index']);

    Route::delete('disable', [TwoFactorController::class, 'destroy']);
   
});

Route::post('passwordConfirmation/{id}', [TwoFactorController::class, 'passwordConfirmation']);

Route::group(['middleware' => ['auth:api']], function(){

    Route::get('users', [UserController::class, 'index'])->middleware( 'role:api,1');

    Route::get('user/profile', [UserController::class, 'getUserProfile']);

    Route::get('user/{id}', [UserController::class, 'show']);

    Route::delete('users/{id}', [UserController::class, 'destroy'])->middleware( 'role:api,1');

    
});

Route::post('user/personal/{id}', [UserController::class, 'updatePersonal']);