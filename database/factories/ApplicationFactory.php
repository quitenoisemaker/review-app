<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    protected $model = Application::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_id' => Role::factory(),
            'applicant_name' => fake()->name(),
            'status' => ApplicationStatus::New,
        ];
    }

    public function shortlisted(): static
    {
        return $this->state(fn (): array => [
            'status' => ApplicationStatus::Shortlisted,
        ]);
    }

    public function declined(): static
    {
        return $this->state(fn (): array => [
            'status' => ApplicationStatus::Declined,
        ]);
    }
}
