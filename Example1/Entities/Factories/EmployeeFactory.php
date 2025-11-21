<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Factories;

use App\Services\Example1\Entities\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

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
            'work_email' => $this->faker->optional()->companyEmail(),
            'mdm_key' => $this->faker->optional()->uuid(),
            'active' => $this->faker->boolean(85),
        ];
    }

    /**
     * Indicate that the employee is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => true,
        ]);
    }

    /**
     * Indicate that the employee is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }

    /**
     * Indicate that the employee has an MDM key.
     */
    public function withMdmKey(): static
    {
        return $this->state(fn (array $attributes) => [
            'mdm_key' => $this->faker->uuid(),
        ]);
    }

    /**
     * Set the organization for the employee.
     */
    public function forOrganization(string $organizationId): static
    {
        return $this->state(fn (array $attributes) => [
            'organization_id' => $organizationId,
        ]);
    }
}
