<?php

namespace Database\Seeders;


use Database\Seeders\RolesSeeder;
use Database\Seeders\LabelsSeeder;
use Database\Seeders\PrioritiesSeeder;
use Database\Seeders\TagsSeeder;
use Database\Seeders\TaskStatusSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RolesSeeder::class,
            UserSeeder::class,
            LabelsSeeder::class,
            PrioritiesSeeder::class,
            TaskStatusSeeder::class,
            TagsSeeder::class,
        ]);

    }
}
