<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Projects;
use App\Models\User;
use App\Models\priorities;
use App\Models\labels;
use App\Models\Lists;
use App\Models\TasksStatus;
use App\Models\TasksAttachments;
use App\Models\TasksDependencies;
use App\Models\TasksLogs;
use App\Models\Tags;
use App\Models\TasksAssignees;
use App\Models\TasksComments;

class Tasks extends Model
{
    use HasFactory;
    protected $table = 'tasks';
    protected $fillable = [
        'projects_id',
        'parent_id',
        'created_by',
        'title',
        'description',
        'priority_id',
        'labels_id',
        'lists_id',
        'display_order',
        'task_status_id',
        'start_date',
        'end_date'
    ];
    protected $dates = ['start_date','end_date','created_at','updated_at'];

    public function project() { 
        return $this->belongsTo(Projects::class, 'projects_id'); 
    }
    public function creator() { 
        return $this->belongsTo(User::class, 'created_by'); 
    }
    public function parent() { 
        return $this->belongsTo(Tasks::class, 'parent_id'); 
    }
    public function children() { 
        return $this->hasMany(Tasks::class, 'parent_id'); 
    }
    public function priority() { 
        return $this->belongsTo(priorities::class, 'priorities_id'); 
    }
    public function label() { 
        return $this->belongsTo(labels::class, 'labels_id'); 
    }
    public function list() { 
        return $this->belongsTo(Lists::class, 'lists_id'); 
    }
    public function status() { 
        return $this->belongsTo(TasksStatus::class, 'tasks_status_id'); 
    }
    public function attachments() { 
        return $this->hasMany(TasksAttachments::class, 'tasks_id'); 
    }
    public function dependencies() { // tasks this task depends on
        return $this->hasMany(TasksDependencies::class, 'tasks_id');
    }
    public function dependents() { // tasks that depend on this one
        return $this->hasMany(TasksDependencies::class, 'dependencies_tasks_id');
    }
    public function logs() { 
        return $this->hasMany(TasksLogs::class, 'tasks_id'); 
    }
    public function tags() { 
        return $this->belongsToMany(Tags::class, 'tasks_tags', 'tasks_id', 'tags_id')->withTimestamps(); 
    }
    public function assignees() { 
        return $this->hasMany(TasksAssignees::class, 'tasks_id'); 
    }
    public function comments() { 
        return $this->hasMany(TasksComments::class, 'tasks_id'); 
    }
}
