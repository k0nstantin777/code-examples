<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Factories;

use App\Integrations\EsNsi\Enums\SyncStatus;
use App\Integrations\EsNsi\Models\SyncEdbEntityEvent;
use App\Services\Example1\Entities\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SyncEdbEntityEvent>
 */
class SyncEdbEntityEventFactory extends Factory
{
    protected $model = SyncEdbEntityEvent::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'edb_entity_guid' => $this->faker->uuid(),
            'edb_entity_type' => Organization::class,
            'status' => SyncStatus::PROCESSING,
            'response' => null,
            'last_requested_at' => null,
        ];
    }

    /**
     * Indicate that the sync event is processing.
     */
    public function processing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SyncStatus::PROCESSING,
            'last_requested_at' => now(),
        ]);
    }

    /**
     * Indicate that the sync event is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SyncStatus::COMPLETED,
            'response' => ['success' => true, 'message' => 'Successfully synced'],
            'last_requested_at' => now(),
        ]);
    }

    /**
     * Indicate that the sync event has failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SyncStatus::FAILED,
            'response' => ['error' => $this->faker->sentence()],
            'last_requested_at' => now(),
        ]);
    }

    /**
     * Indicate that the sync event needs resend.
     */
    public function needResend(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SyncStatus::NEED_RESEND,
            'last_requested_at' => now(),
        ]);
    }
}
