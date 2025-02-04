<?php

namespace Database\Factories;

use App\Models\ScheduleMatch;
use App\Models\Group;
use App\Models\Time;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleMatchFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = ScheduleMatch::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {

        $remark = [
            // 'Cancelled due to incorrect mobile number',
            // 'Your appointment has been approved.',
        ];

        $status = [
            // 'Cancelled',
            // 'Approved',
        ];


        return [
            'name' => $this->faker->word . ' Match',
            'date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'time_id' => Time::inRandomOrder()->first()->id ?? Time::factory()->create()->id, // Use valid time_id
            'group_id' => Group::firstOrCreate( // Create a group if none exist
                ['name' => 'Default Group'], // Ensure name is unique
                ['description' => 'This is a default group for testing purposes.']
            )->id,
            'venue' => $this->faker->address,
            'description' => $this->faker->paragraph,
        ];
    }
}
