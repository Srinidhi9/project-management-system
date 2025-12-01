<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Projects;
use App\Models\User;
use App\Models\ProjectsRoles;

class ProjectsMembers extends Model
{
    use HasFactory;
    protected $fillable = [
        'projects_id',
        'users_id',
        'projects_roles_id',
        'added_by',
        'joined_at',
    ];

     // A project_member belongs to one project
    public function project() {
        return $this->belongsTo(Projects::class, 'projects_id');
    }

    // A project_member is a user
    public function user() {
        return $this->belongsTo(User::class, 'users_id');
    }   

    // The role of the member in the project
    public function projectsRoles() {
        return $this->belongsTo(ProjectsRoles::class, 'projects_roles_id');
    }

    // The user who added this member
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
