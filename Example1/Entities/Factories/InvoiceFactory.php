<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Factories;

use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $organization = Organization::inRandomOrder()->first() ?? Organization::factory()->create();
        $counterparty = Counterparty::inRandomOrder()->first() ?? Counterparty::factory()->create();
        $contract = Contract::inRandomOrder()->first() ?? Contract::factory()->create();
        return [
            'guid' => $this->faker->uuid(),
            'contract_guid' => $contract->guid,
            'organization_guid' => $organization->guid,
            'counterparty_guid' => $counterparty->guid,
            'number' => $this->faker->unique()->numerify('INV-####'),
            'date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'paid' => $this->faker->boolean(30),
            'currency' => $this->faker->randomElement(['RUB', 'USD', 'EUR']),
            'amount' => $this->faker->randomFloat(2, 1000, 1000000),
        ];
    }

    /**
     * Indicate that the invoice is paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'paid' => true,
        ]);
    }

    /**
     * Indicate that the invoice is unpaid.
     */
    public function unpaid(): static
    {
        return $this->state(fn (array $attributes) => [
            'paid' => false,
        ]);
    }

    /**
     * Indicate that the invoice belongs to specific contract.
     */
    public function forContract(string|Contract $contract): static
    {
        return $this->state(fn (array $attributes) => [
            'contract_guid' => $contract instanceof Contract ? $contract->guid : $contract,
        ]);
    }

    /**
     * Indicate that the invoice belongs to specific organization.
     */
    public function forOrganization(string|Organization $organization): static
    {
        return $this->state(fn (array $attributes) => [
            'organization_guid' => $organization instanceof Organization ? $organization->guid : $organization,
        ]);
    }

    /**
     * Indicate that the invoice belongs to specific counterparty.
     */
    public function forCounterparty(string|Counterparty $counterparty): static
    {
        return $this->state(fn (array $attributes) => [
            'counterparty_guid' => $counterparty instanceof Counterparty ? $counterparty->guid : $counterparty,
        ]);
    }

    /**
     * Set the currency for the invoice.
     */
    public function currency(string $currency): static
    {
        return $this->state(fn (array $attributes) => [
            'currency' => $currency,
        ]);
    }
}
