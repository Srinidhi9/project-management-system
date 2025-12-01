<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskStatusSeeder extends Seeder
{
    public function run()
    {
        DB::table('tasks_status')->insert([
            ['name' => 'To Do'],
            ['name' => 'In Progress'],
            ['name' => 'Review'],
            ['name' => 'Completed'],
        ]);
    }
}
