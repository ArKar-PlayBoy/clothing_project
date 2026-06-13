<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AuthFixSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin
        User::updateOrCreate(
            ['email' => 'admin@chrome.com'],
            [
                'name' => 'Chrome Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        // 2. Create Staff
        User::updateOrCreate(
            ['email' => 'staff@chrome.com'],
            [
                'name' => 'Archive Staff',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STAFF,
            ]
        );

        // 3. Create User
        User::updateOrCreate(
            ['email' => 'user@chrome.com'],
            [
                'name' => 'Vault Member',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
            ]
        );
    }
}
