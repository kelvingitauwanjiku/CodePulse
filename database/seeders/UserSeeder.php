<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create the Super Admin
        $admin = User::create([
            'name'              => 'System Administrator',
            'email'             => 'admin@codepulse.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('qwertyui'),
            'remember_token'    => Str::random(10),
        ]);

        // Assign the role (Ensure RoleSeeder runs before this!)
        $admin->assignRole('admin');

        // 2. Create a Test User
        User::create([
            'name'              => 'Test User',
            'email'             => 'user@codepulse.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('qwertyui'),
            'remember_token'    => Str::random(10),
        ]);

        // 3. Create 10 Random Users
        User::factory(10)->create();
    }
}
