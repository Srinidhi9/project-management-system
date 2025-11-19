<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Lists;
use App\Models\ProjectsRoles;
use App\Models\ProjectsMembers;
use App\Models\User;

class Projects extends Model
{
    use HasFactory,
    SoftDeletes;
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'created_by',
    ];

    // Project has many lists (Kanban/task lists)
    public function lists()
    {
        return $this->hasMany(Lists::class, 'projects_id');
    }
    // A project has many members (through pivot)
    public function members()
    {
        return $this->hasMany(ProjectsMembers::class, 'projects_id');
    }

    // A project has many roles
    public function roles()
    {
        return $this->hasMany(ProjectsRoles::class, 'projects_id');
    }

    // A project was created by one user
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
