<?php

namespace Database\Seeders;

use App\Models\User;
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

        User::insert([
            'first_name' => 'Omincs',
            'last_name' => 'Admin',
            'email' => 'admin1@example.com',
            'password' => Hash::make('Admin@123'),
            'phone_number' => '1234567890',
            'is_admin' => true,
            'is_active' => true,
        ]);
    }
}
