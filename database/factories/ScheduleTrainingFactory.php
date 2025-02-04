<?php

namespace Database\Factories;

use App\Models\ScheduleTraining;
use App\Models\Group;
use App\Models\Time;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleTrainingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = ScheduleTraining::class;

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
            'name' => $this->faker->word . ' Training',
            'date' => $this->faker->dateTimeBetween('now', '+2 months'),
            'time_id' => Time::inRandomOrder()->first()->id ?? Time::factory()->create()->id, // Use valid time_id
            'group_id' => Group::firstOrCreate(
                ['name' => 'Default Group'],
                ['description' => 'This is a default group for testing purposes.']
            )->id,
            'venue' => $this->faker->city,
        ];
    }
}
