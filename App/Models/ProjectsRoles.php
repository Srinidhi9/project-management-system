<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Roles;
use App\Models\Projects;
use App\Models\ProjectsMembers;

class ProjectsRoles extends Model
{
    use HasFactory;

    protected $fillable = [
        'projects_id',
        'roles_id',
    ];

    // belongs to a Role
    public function role() {
        return $this->belongsTo(Roles::class, 'roles_id');
    }

    // belongs to a Project
    public function project() {
        return $this->belongsTo(Projects::class, 'projects_id');
    }

    // has many members assigned to this project-role
    public function members()
    {
        return $this->hasMany(ProjectsMembers::class, 'projects_roles_id');
    }
}
