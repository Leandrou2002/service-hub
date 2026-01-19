<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'created_by' => User::factory(),
            'assigned_to' => null, // opcional
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->optional()->paragraph(),
            'status' => $this->faker->randomElement(['open', 'processing', 'done']),
            'priority' => $this->faker->optional()->randomElement(['low', 'medium', 'high']),
            'attachment_path' => null,
        ];
    }

    /**
     * Define um responsável (assignee) para o ticket.
     */
    public function assigned(): static
    {
        return $this->state(fn () => [
            'assigned_to' => User::factory(),
        ]);
    }

    /**
     * Garante status específico.
     */
    public function open(): static
    {
        return $this->state(fn () => ['status' => 'open']);
    }

    public function processing(): static
    {
        return $this->state(fn () => ['status' => 'processing']);
    }

    public function done(): static
    {
        return $this->state(fn () => ['status' => 'done']);
    }

    public function withDetail(array $detail = []): static
    {
        return $this->afterCreating(function (Ticket $ticket) use ($detail) {
            $ticket->detail()->create($detail);
        });
    }
}
