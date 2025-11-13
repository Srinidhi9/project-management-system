<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ProjectsRoles;
use App\Models\Projects;

class Roles extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];

    //Roles can belong to many projects (through ProjectRole)
    public function projectsRoles() {
        return $this->hasMany(ProjectsRoles::class, 'roles_id');
    }
}
