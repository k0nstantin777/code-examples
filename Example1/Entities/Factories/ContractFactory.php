<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Factories;

use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    protected $model = Contract::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $organization = Organization::inRandomOrder()->first() ?? Organization::factory()->create();
        $counterparty = Counterparty::inRandomOrder()->first() ?? Counterparty::factory()->create();
        return [
            'guid' => $this->faker->uuid(),
            'number' => $this->faker->unique()->numerify('Contract-####'),
            'date' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'title' => $this->faker->optional()->sentence(),
            'organization_guid' => $organization->guid,
            'counterparty_guid' => $counterparty->guid,
            'mdm_key' => $this->faker->optional()->uuid(),
        ];
    }

    /**
     * Indicate that the contract belongs to specific organization.
     */
    public function forOrganization(string|Organization $organization): static
    {
        return $this->state(fn (array $attributes) => [
            'organization_guid' => $organization instanceof Organization ? $organization->guid : $organization,
        ]);
    }

    /**
     * Indicate that the contract belongs to specific counterparty.
     */
    public function forCounterparty(string|Counterparty $counterparty): static
    {
        return $this->state(fn (array $attributes) => [
            'counterparty_guid' => $counterparty instanceof Counterparty ? $counterparty->guid : $counterparty,
        ]);
    }

    /**
     * Indicate that the contract has an MDM key.
     */
    public function withMdmKey(): static
    {
        return $this->state(fn (array $attributes) => [
            'mdm_key' => $this->faker->uuid(),
        ]);
    }
}
