<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'        => 'Admin',
            'email'       => 'admin@example.com',
            'password'    => 'Password123#',
            'is_admin'     => 1,
            'created_at'  => now(),
            'updated_at'  => now()
        ]);

        User::create([
            'name'        => 'User',
            'email'       => 'user@example.com',
            'password'    => 'Password123#',
            'is_admin'     => 0,
            'created_at'  => now(),
            'updated_at'  => now()
        ]);
    }
}
