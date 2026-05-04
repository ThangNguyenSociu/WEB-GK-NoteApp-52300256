<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('email', 'test@example.com')->exists()) {
            User::create([
                'name' => 'Tài khoản Test',
                'email' => 'test@example.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(), // ---> setup mẫu tài khoản ĐÃ KÍCH HOẠT qua email
            ]);
        }
    }
}