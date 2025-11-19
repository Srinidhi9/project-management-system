<?php

namespace Database\Seeders;


use App\Models\User;
use Database\Seeders\RolesSeeder;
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
            'last_name' => 'Admin1',
            'email' => 'admin1@example.com',
            'password' => Hash::make('Admin@123'),
            'phone_number' => '1234567890',
            'is_admin' => true,
            'is_active' => true,
        ]);

        User::insert([
            'first_name' => 'Omincs',
            'last_name' => 'User1',
            'email' => 'user1@example.com',
            'password' => Hash::make('User@123'),
            'phone_number' => '1234567891',
            'is_admin' => false,
            'is_active' => true,

        ]);

        User::insert([
            'first_name' => 'Omincs',
            'last_name' => 'User2',
            'email' => 'user2@example.com',
            'password' => Hash::make('User@123'),
            'phone_number' => '1234567892',
            'is_admin' => false,
            'is_active' => true,

        ]);

        $this->call([
            RolesSeeder::class,
        ]);

    }
}
