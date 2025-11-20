<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;
use App\Models\User;

class TasksAssignees extends Model
{
    protected $table = 'task_assignees';
    protected $fillable = [
        'tasks_id',
        'assigned_to'
    ];
    public function task(){ 
        return $this->belongsTo(Tasks::class,'tasks_id'); 
    }
    public function user(){ 
        return $this->belongsTo(User::class,'assigned_to');
    }
}
