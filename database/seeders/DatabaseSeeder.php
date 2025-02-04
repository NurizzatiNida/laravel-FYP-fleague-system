<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ScheduleTraining;
use App\Models\ScheduleMatch;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();
        $this->call([
            CreateSpecializationSeeder::class,
            CreateUserSeeder::class,
            PlayerSeeder::class,
            TimeSeeder::class,
            GroupSeeder::class,
            ScheduleMatchSeeder::class,
            ScheduleTrainingSeeder::class,
            //ScheduleSeeder::class,

  
            
        ]);

        // Create 10 training schedules
        ScheduleTraining::factory()->count(1)->create();

        // Create 10 match schedules
        ScheduleMatch::factory()->count(1)->create();
    }
}
