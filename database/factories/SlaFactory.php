<?php

namespace Database\Factories;

use App\Models\Priority;
use App\Models\Sla;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sla>
 */
class SlaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'priority_id' => Priority::factory(),
            'response_time_minutes' => 60,
            'resolution_time_minutes' => 240,
        ];
    }
}
