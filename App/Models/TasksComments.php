<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Tasks;
use App\Models\Mentions;

class TasksComments extends Model
{
    protected $table = 'tasks_comments';
    protected $fillable = [
        'users_id',
        'tasks_id',
        'parent_id',
        'comment'
    ];
    public function user(){ 
        return $this->belongsTo(User::class,'users_id'); 
    }
    public function task(){ 
        return $this->belongsTo(Tasks::class,'tasks_id'); 
    }
    public function parent(){ 
        return $this->belongsTo(TasksComments::class,'parent_id'); 
    }
    public function children(){ 
        return $this->hasMany(TasksComments::class,'parent_id'); 
    }
    public function mentions(){ 
        return $this->hasMany(Mentions::class,'task_comments_id'); 
    }
}
