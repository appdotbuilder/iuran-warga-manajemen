<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@rt.com'],
            [
                'name' => 'Administrator RT',
                'email' => 'admin@rt.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create treasurer user
        User::firstOrCreate(
            ['email' => 'bendahara@rt.com'],
            [
                'name' => 'Bendahara RT',
                'email' => 'bendahara@rt.com',
                'password' => Hash::make('password'),
                'role' => 'treasurer',
                'email_verified_at' => now(),
            ]
        );

        // Create sample resident user
        User::firstOrCreate(
            ['email' => 'warga@rt.com'],
            [
                'name' => 'Warga RT',
                'email' => 'warga@rt.com',
                'password' => Hash::make('password'),
                'role' => 'resident',
                'email_verified_at' => now(),
            ]
        );
    }
}