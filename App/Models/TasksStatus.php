<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;

class TasksStatus extends Model
{
    protected $table='tasks_status'; 
    protected $fillable=[
        'name',
        'display_order'
    ]; 
    public function tasks(){ 
        return $this->hasMany(Tasks::class,'task_status_id'); 
    } 
}
