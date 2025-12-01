<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Tasks\TasksAssigneesController;
use App\Http\Controllers\Api\Tasks\TasksController;
use App\Http\Controllers\Api\Tasks\TasksTagsController;
use App\Http\Controllers\Api\Tasks\TagsController;
use App\Http\Controllers\Api\Tasks\TasksCommentsController;
use App\Http\Controllers\Api\Tasks\TasksAttachmentsController;
use App\Http\Controllers\Api\Tasks\TaksDependenicesController;
use App\Http\Controllers\Api\Tasks\PrioritiesController;
use App\Http\Controllers\Api\Tasks\TaksLogsController;
use App\Http\Controllers\Api\Tasks\LabelsController;
use App\Http\Controllers\Api\Tasks\TasksStatusController;


Route::group(['middleware' => ['auth:api']],function(){

    Route::post('/projects/{projectId}/tasks', [TasksController::class, 'store'])->name('tasks.create');

    Route::get('/projects/{projectId}/tasks', [TasksController::class, 'index'])->name('tasks.list');

    Route::get('/projects/{projectId}/tasks/{tasksId}', [TasksController::class, 'show'])->name('tasks.show');

    Route::put('/tasks/{tasksId}', [TasksController::class, 'update'])->name('tasks.update');

    Route::delete('/tasks/{tasksId}', [TasksController::class, 'destroy'])->name('tasks.delete');

    Route::put('/{id}/status', [TasksController::class, 'updateStatus'])->name('tasks.status.update');

   

    Route::put('/tasks/{id}/move', [TasksController::class, 'move'])->name('tasks.lists.move');



    Route::post('/tasks/assign', [TasksAssigneesController::class, 'assign'])->name('tasks.assign');

    Route::post('/tasks/unassign', [TasksAssigneesController::class, 'unassign'])->name('tasks.unassignee');



    Route::get('/{task}/tags', [TasksTagsController::class, 'index'])->name('taks.tags.list');

    Route::post('/{task}/tags', [TasksTagsController::class, 'store'])->name('tasks.tags.create');      

    Route::delete('/{task}/tags/{tag}', [TasksTagsController::class, 'destroy'])->name('tasks.tags.remove'); 

    Route::put('/{task}/tags/sync', [TasksTagsController::class, 'sync'])->name('tasks.tags.replace');       

    Route::get('/{taskId}/attachments', [TasksAttachmentsController::class, 'index'])->name('taskattachment.list');

    Route::post('/{taskId}/attachments', [TasksAttachmentsController::class, 'store'])->name('taskattachments.create');

    Route::delete('/{taskId}/attachments/{attachmentId}', [TasksAttachmentsController::class, 'destroy'])->name('taskattachments.delete');


    Route::get('/{taskId}/comments', [TasksCommentsController::class, 'index'])->name('taskscomments.list');

    Route::post('/{taskId}/comments', [TasksCommentsController::class, 'store'])->name('taskscomments.store');  
    
    Route::delete('/comments/{id}', [TasksCommentsController::class, 'destroy'])->name('taskscomments.delete');


    Route::get('/{taskId}/dependencies', [TaksDependenicesController::class, 'index']);

    Route::post('/{taskId}/dependencies', [TaksDependenicesController::class, 'store']);

    Route::delete('/dependencies/{id}', [TaksDependenicesController::class, 'destroy']);


    Route::get('/priorities', [PrioritiesController::class, 'index'])->name('priorities.list');

    Route::post('/priorities', [PrioritiesController::class, 'store'])->name('priorities.create');

    Route::get('/priorities/{id}', [PrioritiesController::class, 'show'])->name('priorities.show');

    Route::put('/priorities/{id}', [PrioritiesController::class, 'update'])->name('priorities.update');

    Route::delete('/priorities/{id}', [PrioritiesController::class, 'destroy'])->name('delete');


    Route::get('tasklogs/{task_id}', [TaksLogsController::class, 'index'])->name('taskslogs.list');

    Route::post('tasklogs/', [TaksLogsController::class, 'store'])->name('taskslogs.create');

    Route::get('tasklogs/show/{id}', [TaksLogsController::class, 'show'])->name('taskslogs.show');

    Route::put('tasklogs/{id}', [TaksLogsController::class, 'update'])->name('taskslogs.update');

    Route::delete('tasklogs/{id}', [TaksLogsController::class, 'destroy'])->name('taskslogs.delete');

    Route::get('/labels', [LabelsController::class, 'index'])->name('labels.list');

    Route::post('/labels', [LabelsController::class, 'store'])->name('labels.create');

    Route::get('/labels/{id}', [LabelsController::class, 'show'])->name('labels.show');

    Route::put('/labels/{id}', [LabelsController::class, 'update'])->name('labels.update');

    Route::delete('/labels/{id}', [LabelsController::class, 'destroy'])->name('labels.delete');

    Route::get('/task-statuses', [TasksStatusController::class, 'index']);

    
    Route::post('/task-statuses', [TasksStatusController::class, 'store']);
    
    Route::get('/task-statuses/{id}', [TasksStatusController::class, 'show']);
    
    Route::put('/task-statuses/{id}', [TasksStatusController::class, 'update']);
    
    Route::delete('/task-statuses/{id}', [TasksStatusController::class, 'destroy']);

});

Route::group(['middleware' => ['auth:api'], 'prefix' => 'tags'], function () {

    Route::get('/', [TagsController::class, 'index'])->name('tags.list');

    Route::post('/', [TagsController::class, 'store'])->name('tags.create');

    Route::get('/{id}', [TagsController::class, 'show'])->name('tags.show');

    Route::put('/tags/{id}', [TagsController::class, 'update'])->name('tags.update');

    Route::delete('/tags/{id}', [TagsController::class, 'destroy'])->name('tags.delete');

});