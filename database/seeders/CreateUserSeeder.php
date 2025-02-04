<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use App\Models\Player;
use App\Models\Coach;
use Illuminate\Support\Facades\Log;

class CreateUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'user',
                'email' => 'user@gmail.com',
                'phone' => '1234567890', // Example phone number
                'dob' => '1990-01-01', // Example date of birth
                'address' => '123 Main St', // Example address
                'password' => bcrypt('123456'),
                'role' => 1,
            ],
            [
                'name' => 'Ahmad Harith',
                'email' => 'coach@gmail.com',
                'phone' => '1234567890', // Example phone number
                'dob' => '1990-01-01', // Example date of birth
                'address' => '123 Main St', // Example address
                'password' => bcrypt('123456'),
                'role' => 0,
            ],
            [
                'name' => 'Mohammad Faris',
                'email' => 'coach2@gmail.com',
                'phone' => '1234567890', // Example phone number
                'dob' => '1990-01-01', // Example date of birth
                'address' => '123 Main St', // Example address
                'password' => bcrypt('123456'),
                'role' => 0,
            ],
            [
                'name' => 'Raziq Fadhli',
                'email' => 'coach3@gmail.com',
                'phone' => '1234567890', // Example phone number
                'dob' => '1990-01-01', // Example date of birth
                'address' => '123 Main St', // Example address
                'password' => bcrypt('123456'),
                'role' => 0,
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'phone' => '1234567890', // Example phone number
                'dob' => '1990-01-01', // Example date of birth
                'address' => '123 Main St', // Example address
                'password' => bcrypt('123456'),
                'role' => 2,
            ],

        ];
        foreach ($users as $userData) {
            $user = User::create($userData);

            // Create associated role-specific record
            if ($user->role == 'player') {
                Player::create(['user_id' => $user->id]);
            } elseif ($user->role == 'user') {
                Coach::create(['user_id' => $user->id, 'specialization_id' => rand(1,5)]);
            } elseif ($user->role == 'admin') {
                Admin::create(['user_id' => $user->id]);
            }
        };
        
    }
}

