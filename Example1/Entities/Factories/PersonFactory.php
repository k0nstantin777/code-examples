<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Factories;

use App\Services\Example1\Entities\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Person>
 */
class PersonFactory extends Factory
{
    protected $model = Person::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'guid' => $this->faker->uuid(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'middle_name' => $this->faker->optional()->firstName(),
            'organization_id' => $this->faker->optional()->uuid(),
            'department_name' => $this->faker->optional()->randomElement([
                'IT Department',
                'Human Resources',
                'Finance',
                'Sales',
                'Marketing',
                'Operations',
                'Legal',
            ]),
            'position' => $this->faker->optional()->jobTitle(),
            'city' => $this->faker->optional()->city(),
            'mobile_phone' => $this->faker->optional()->phoneNumber(),
            'work_phone' => $this->faker->optional()->phoneNumber(),
            'work_email' => $this->faker->optional()->companyEmail(),
            'mdm_key' => $this->faker->optional()->uuid(),
        ];
    }

    /**
     * Indicate that the person has an MDM key.
     */
    public function withMdmKey(): static
    {
        return $this->state(fn (array $attributes) => [
            'mdm_key' => $this->faker->uuid(),
        ]);
    }

    /**
     * Set the organization for the person.
     */
    public function forOrganization(string $organizationId): static
    {
        return $this->state(fn (array $attributes) => [
            'organization_id' => $organizationId,
        ]);
    }
}
