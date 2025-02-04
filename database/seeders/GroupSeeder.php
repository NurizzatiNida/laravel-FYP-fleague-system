<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [
            ['name' => 'Under 12 (U12)', 'description' => 'Teams for players under 12 years old.'],
            ['name' => 'Under 14 (U14)', 'description' => 'Teams for players under 14 years old.'],
            ['name' => 'Under 16 (U16)', 'description' => 'Teams for players under 16 years old.'],
            ['name' => 'Under 18 (U18)', 'description' => 'Teams for players under 18 years old.'],
        ];

        foreach ($groups as $group) {
            // Use firstOrCreate to avoid duplicates
            Group::firstOrCreate(['name' => $group['name']], $group);
        }
    }
}
