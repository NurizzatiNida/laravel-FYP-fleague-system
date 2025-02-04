<?php

namespace Database\Seeders;

use App\Models\Specialization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateSpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Specialization::create([
            'specialization' => 'Sports Coaching',
            'created_at' => now(),
        ]);
        Specialization::create([
            'specialization' => 'Personal Development Coaching',
            'created_at' => now(),
        ]);
        Specialization::create([
            'specialization' => 'Health and Wellness Coaching',
            'created_at' => now(),
        ]);
        Specialization::create([
            'specialization' => 'Creative Coaching',
            'created_at' => now(),
        ]);
        Specialization::create([
            'specialization' => 'Business Coaching',
            'created_at' => now(),
        ]);
    }
}
