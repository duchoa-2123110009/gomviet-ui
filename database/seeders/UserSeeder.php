<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        DB::table('users')->updateOrInsert(
            ['email' => 'gay@gmail.com'],
            [
                'name' => 'Administrator',
                'phone' => '0999999999',
                'username' => 'admin',
                'password' => Hash::make('123456'),
                'roles' => 'admin',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        // STAFF
        DB::table('users')->updateOrInsert(
    ['email' => 'botnhanvien@gmail.com'],
    [
        'name' => 'Staff User',
        'phone' => '0977777777',
        'username' => 'staff',
        'password' => Hash::make('123456'),
        'roles' => 'staff', // ✅ phải đúng y chang enum
        'updated_at' => now(),
        'created_at' => now(),
    ]
);

        // CUSTOMER
        DB::table('users')->updateOrInsert(
            ['email' => 'bibot1@gmail.com'],
            [
                'name' => 'bibot',
                'phone' => '0988888888',
                'username' => 'botbot',
                'password' => Hash::make('123456'),
                'roles' => 'customer',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}