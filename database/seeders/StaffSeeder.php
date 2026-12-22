<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'staff@queue.com'],
            [
                'name' => 'Queue Staff',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );
    }
}