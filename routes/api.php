<?php


use App\Http\Controllers\Api\Client\AuthController;
use App\Http\Controllers\Api\Client\TokensController;
use App\Http\Controllers\Api\UserAuth\TwoFactorController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AccessTokenController;

/*
 * API Routes
 *
 * Here is where you register all of your API routes.
 * These routes are loaded by the RouteServiceProvider within a group
 * that is assigned the "api" middleware group.
 */


Route::post('/oauth/token', [AccessTokenController::class, 'issueToken'])
    ->name('passport.token');
Route::prefix('v1')->group(function () {

    require __DIR__ . '/api/v1/users.php';

    Route::group(['prefix' => 'user'], function () {

        Route::post('enable/{id}', [TwoFactorController::class, 'store']);
        Route::get('QRCode/{id}', [TwoFactorController::class, 'show']);
        Route::get('recoveryCodes/{id}', [TwoFactorController::class, 'index']);
        Route::delete('disable/{id}',[TwoFactorController::class, 'destroy']);

        
    });

    Route::middleware('auth:api')->group(function () {
        Route::post('passwordConfirmation/{id}', [TwoFactorController::class, 'passwordConfirmation']);
    });

});





