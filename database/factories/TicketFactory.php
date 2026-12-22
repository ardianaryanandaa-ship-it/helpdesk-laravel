<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Priority;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subject' => fake()->sentence(),
            'description' => fake()->paragraphs(2, true),
            'category' => fn (): string => Category::query()->inRandomOrder()->value('name')
                ?? Category::factory()->create()->name,
            'priority' => fn (): string => Priority::query()->inRandomOrder()->value('code')
                ?? Priority::factory()->create()->code,
            'status' => fn (): string => TicketStatus::query()->inRandomOrder()->value('code')
                ?? TicketStatus::factory()->create()->code,
        ];
    }
}
