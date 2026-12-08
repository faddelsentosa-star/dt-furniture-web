<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dtfurniture.com'],
            [
                'name' => 'Administrator DT Furniture',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
    }
}
