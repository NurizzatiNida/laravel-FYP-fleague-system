<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Time;

class TimeSeeder extends Seeder
{
    public function run(): void
    {
        $times = [
            ['time' => '08:00'],
            ['time' => '09:00'],
            ['time' => '10:00'],
            ['time' => '11:00'],
            ['time' => '12:00'],
            ['time' => '13:00'],
            ['time' => '14:00'],
            ['time' => '15:00'],
            ['time' => '16:00'],
            ['time' => '17:00'],
            ['time' => '18:00'],
            ['time' => '19:00'],
            ['time' => '20:00'],
            ['time' => '21:00'],
            ['time' => '22:00'],
        ];

        foreach ($times as $time) {
            Time::firstOrCreate(['time' => $time['time']]);
        }
    }
}
