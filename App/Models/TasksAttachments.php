<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;

class TasksAttachments extends Model
{
    protected $table = 'tasks_attachments';
    protected $fillable = [
        'tasks_id',
        'file_name',
        'file_type',
        'file_size',
        'path'
    ];
    public function task(){ 
        return $this->belongsTo(Tasks::class,'tasks_id'); 
    }
}
