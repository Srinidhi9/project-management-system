<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;
use App\Models\User;

class TasksDependencies extends Model
{
    protected $table = 'tasks_dependencies';
    protected $fillable = [
        'tasks_id',
        'dependencies_tasks_id',
        'dependencies_type',
        'created_by'
    ];
    public function task(){ 
        return $this->belongsTo(Tasks::class,'tasks_id'); 
    }
    public function dependency(){ 
        return $this->belongsTo(Tasks::class,'dependency_tasks_id'); 
    }
    public function creator(){ 
        return $this->belongsTo(User::class,'created_by'); 
    }
}
