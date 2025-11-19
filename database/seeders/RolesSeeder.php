<?php

namespace Database\Seeders;

use App\Models\Roles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            'Project admin',
            'Team Lead',
            'Backend Developer',
            'Frontend Developer',
            'Tester',
            'Designer',
            'Client',
        ];

        foreach ($roles as $role) {
            Roles::create(['name' => $role]);
        }
    }
}
