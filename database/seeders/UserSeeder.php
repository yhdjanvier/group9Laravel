<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // demo account for the teacher (already activated)
        User::updateOrCreate(
            ['email' => 'teacher@demo.com'],
            ['password' => Hash::make('Teacher@123'), 'is_active' => true, 'token' => null]
        );

        // 7 sample users (to see the pagination)
        for ($i = 1; $i <= 7; $i++) {
            User::updateOrCreate(
                ['email' => 'sample' . $i . '@demo.com'],
                ['password' => Hash::make('Sample@123'), 'is_active' => true, 'token' => null]
            );
        }
    }
}
