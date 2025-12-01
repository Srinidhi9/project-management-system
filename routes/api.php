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

    require __DIR__ . '/api/v1/projects.php';

    require __DIR__ . '/api/v1/tasks.php';


});

Route::group(['prefix' => 'v1/client'], function () {

    Route::get('/token', [TokensController::class, 'index'])->name('api.client.token');

    Route::post('/refreshToken', [AuthController::class, 'refreshToken'])->name('api.client.refreshToken');


});





