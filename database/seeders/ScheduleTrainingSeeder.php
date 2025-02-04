<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ScheduleTraining;
use App\Models\Time;

class ScheduleTrainingSeeder extends Seeder
{
    public function run(): void
    {
        // Check if there are any times available
        $time = Time::first();

        if (!$time) {
            $this->command->error('No times found. Please run the TimeSeeder first.');
            return;
        }

        ScheduleTraining::factory()->count(1)->create([
            'time_id' => Time::inRandomOrder()->first()->id,
        ]);
    }
}

