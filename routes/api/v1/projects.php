<?php

use App\Http\Controllers\Api\Projects\ListsController;
use App\Http\Controllers\Api\Projects\ProjectsRolesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Projects\RolesController;  
use App\Http\Controllers\Api\Projects\ProjectsMembersController;
use App\Http\Controllers\Api\Projects\ProjectsController;

Route::group(['middleware' => ['auth:api'], 'prefix' => 'projects'],function(){

    Route::get('/roles', [RolesController::class, 'index'])->name('roles.index');
        
    // Route::post('/{id}/roles', [RolesController::class, 'store'])->name('roles.store');

    // Route::put('/roles/{id}', [RolesController::class, 'update'])->name('roles.update');

    Route::delete('/{projectId}/roles/{roleId}', [RolesController::class, 'destroy'])->name('roles.destroy');


    Route::get('{projectId}/lists', [ListsController::class, 'index'])->name('lists.index');

    Route::post('/lists', [ListsController::class, 'store'])->name('lists.store');

    Route::put('/lists/{id}', [ListsController::class, 'update'])->name('lists.update');

    Route::delete('/lists/{id}', [ListsController::class, 'destroy'])->name('lists.destroy');


    Route::prefix('project-members')->group(function () {

        // Route::get('/', [ProjectsMembersController::class, 'index'])->name('projectMmbers.index');  

        Route::post('/{projectId}', [ProjectsMembersController::class, 'store'])->name('projectMmbers.store');      

        // Route::get('/{id}', [ProjectsMembersController::class, 'show'])->name('projectMmbers.show');      

        Route::put('/{id}', [ProjectsMembersController::class, 'update'])->name('projectMmbers.update');     

        Route::delete('/{id}', [ProjectsMembersController::class, 'destroy'])->name('projectMmbers.delete'); 
    });


    Route::get('/', [ProjectsController::class, 'index'])->name('projects.index'); 

    Route::post('/', [ProjectsController::class, 'store'])->name('projects.create');

    Route::get('/{id}', [ProjectsController::class, 'show'])->name('projects.show');  

    Route::put('/{id}', [ProjectsController::class, 'update'])->name('projects.update');

    Route::delete('/{id}', [ProjectsController::class, 'destroy'])->name('projects.delete');

    Route::post('/{projectId}/roles',[ProjectsRolesController::class, 'store'])->name('projectRoles.create');

});