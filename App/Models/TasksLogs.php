<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Tasks;

class TasksLogs extends Model
{
    use HasFactory;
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

    protected $casts = [
        'changed_from_json' => 'array',
        'changed_to_json' => 'array',
    ];
    public function user(){ 
        return $this->belongsTo(User::class,'users_id'); 
    }
    public function task(){ 
        return $this->belongsTo(Tasks::class,'tasks_id'); 
    }
}
