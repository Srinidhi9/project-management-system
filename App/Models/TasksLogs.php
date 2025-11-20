<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Tasks;

class TasksLogs extends Model
{
    protected $table = 'tasks_logs';
    protected $fillable = [
        'users_id',
        'tasks_id',
        'action',
        'changed_from',
        'changed_to',
        'changed_from_json',
        'changed_to_json'
    ];
    public function user(){ 
        return $this->belongsTo(User::class,'users_id'); 
    }
    public function task(){ 
        return $this->belongsTo(Tasks::class,'tasks_id'); 
    }
}
