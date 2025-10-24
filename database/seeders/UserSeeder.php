<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Administrator', 'Manager', 'User'];

        foreach ($roles as $i => $role) {
            User::create([
                'name'     => $role . ' Demo',
                'email'    => strtolower($role) . '@userapi.com',
                'password' => Hash::make('Password1234!'),
                'role'     => $role,
            ]);
        }
    }
}
