<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\PlanOccasion;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlanOccasion>
 */
class PlanOccasionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'brand_profile_id' => null,
            'name' => fake()->sentence(3),
            'date' => now()->addMonth()->toDateString(),
            'repeats_yearly' => false,
            'note' => null,
        ];
    }
}
