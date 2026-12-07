<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ContentPlanSource;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ContentPlanSource>
 */
class ContentPlanSourceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'social_account_id' => fn (array $attributes) => SocialAccount::factory()->facebook()->create(['workspace_id' => $attributes['workspace_id']]),
            'sheet_id' => Str::random(44),
            'gid' => (string) fake()->numberBetween(1, 2_000_000_000),
            'name' => fake()->words(3, true),
        ];
    }

    public function forAccount(SocialAccount $account): static
    {
        return $this->state(fn (array $attributes) => [
            'workspace_id' => $account->workspace_id,
            'social_account_id' => $account->id,
        ]);
    }
}
