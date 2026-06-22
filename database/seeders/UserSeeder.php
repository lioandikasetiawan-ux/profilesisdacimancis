<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
public function run(): void
{
    // Admin (Role 1)
    User::create([
        'name' => 'Admin Sisda',
        'username' => 'admin',
        'password' => Hash::make('sisda'),
        'role' => 1,
    ]);

    // Super Admin (Role 2)
    User::create([
        'name' => 'Super Admin',
        'username' => 'superadmin',
        'password' => Hash::make('supersisda'),
        'role' => 2,
    ]);
}
}