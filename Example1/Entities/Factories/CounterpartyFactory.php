<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Factories;

use App\Services\Example1\Entities\Models\Counterparty;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Counterparty>
 */
class CounterpartyFactory extends Factory
{
    protected $model = Counterparty::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'guid' => $this->faker->uuid(),
            'name' => $this->faker->company(),
            'inn' => $this->faker->numerify('##########'),
            'okved' => $this->faker->optional()->numerify('##.##'),
            'oktmo' => $this->faker->optional()->numerify('########'),
            'kpp' => $this->faker->optional()->numerify('#########'),
            'ogrn' => $this->faker->optional()->numerify('#############'),
            'mdm_key' => $this->faker->optional()->uuid(),
        ];
    }

    /**
     * Indicate that the counterparty has an MDM key.
     */
    public function withMdmKey(): static
    {
        return $this->state(fn (array $attributes) => [
            'mdm_key' => $this->faker->uuid(),
        ]);
    }
}
