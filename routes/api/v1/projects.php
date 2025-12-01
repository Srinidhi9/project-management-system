<?php

use App\Http\Controllers\Api\Projects\ListsController;
use App\Http\Controllers\Api\Projects\ProjectsRolesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Projects\RolesController;  
use App\Http\Controllers\Api\Projects\ProjectsMembersController;
use App\Http\Controllers\Api\Projects\ProjectsController;

Route::group(['middleware' => ['auth:api'], 'prefix' => 'projects'],function(){

    Route::get('/roles', [RolesController::class, 'index'])->name('roles.index');
        
    Route::post('/roles', [RolesController::class, 'store'])->name('roles.store');

    // Route::put('/roles/{id}', [RolesController::class, 'update'])->name('roles.update');

    Route::delete('/{projectId}/roles/{roleId}', [RolesController::class, 'destroy'])->name('roles.destroy');


    Route::get('{projectId}/lists', [ListsController::class, 'index'])->name('lists.index');

    Route::post('{projectId}/lists', [ListsController::class, 'store'])->name('lists.store');

    Route::get('{projectId}/lists/{id}', [ListsController::class, 'show'])->name('lists.show');

    Route::put('{projectId}/lists/{id}', [ListsController::class, 'update'])->name('lists.update');

    Route::delete('{projectId}/lists/{id}', [ListsController::class, 'destroy'])->name('lists.destroy');


    Route::prefix('project-members')->group(function () {

        Route::get('/{projectId}', [ProjectsMembersController::class, 'index'])->name('projectMembers.index');  

        Route::post('/{projectId}', [ProjectsMembersController::class, 'store'])->name('projectMembers.store');      

        Route::get('/{id}', [ProjectsMembersController::class, 'show'])->name('projectMembers.show');      

        Route::put('/{projectId}/member/{memberId}', [ProjectsMembersController::class, 'update'])->name('projectMembers.update');     

        Route::delete('/{id}', [ProjectsMembersController::class, 'destroy'])->name('projectMembers.delete'); 
    });


    Route::get('/', [ProjectsController::class, 'index'])->name('projects.index'); 

    Route::post('/', [ProjectsController::class, 'store'])->name('projects.create');

    Route::get('/{id}', [ProjectsController::class, 'show'])->name('projects.show');  

    Route::put('/{id}', [ProjectsController::class, 'update'])->name('projects.update');

    Route::delete('/{id}', [ProjectsController::class, 'destroy'])->name('projects.delete');

    Route::post('/{projectId}/roles',[ProjectsRolesController::class, 'store'])->name('projectRoles.create');

});