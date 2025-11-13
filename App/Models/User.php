<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\Contracts\OAuthenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable implements OAuthenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone_number',
        'two_factor_confirmed_at',
        'last_login',
        'is_admin',
        'is_active',
        'profile_photo', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // 'email_verified_at' => 'datetime',
        ];
    }

    // User can be part of many projects
    public function projectMembers()
    {
        return $this->hasMany(ProjectsMembers::class, 'users_id');
    }

     // User can create multiple projects
    public function createdProjects()
    {
        return $this->hasMany(Projects::class, 'created_by');
    }

     // A user can belong to many projects (through pivot table)
    public function projects()
    {
        return $this->belongsToMany(Projects::class, 'project_members', 'user_id', 'project_id');
    }

}
