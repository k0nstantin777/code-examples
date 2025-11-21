<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Factories;

use App\Services\Example1\Entities\Enums\BatchRequestStatus;
use App\Services\Example1\Entities\Models\BatchRequest;
use App\Services\Example1\Entities\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BatchRequest>
 */
class BatchRequestFactory extends Factory
{
    protected $model = BatchRequest::class;

    /**
     * Определить состояние модели по умолчанию.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'entity_type' => Organization::class,
            'status' => BatchRequestStatus::PENDING,
            'payload' => [
                [
                    'guid' => $this->faker->uuid(),
                    'name' => $this->faker->company(),
                    'inn' => $this->faker->numerify('##########'),
                ],
            ],
            'checksum' => $this->faker->sha256(),
            'total_records' => 1,
            'processed_records' => 0,
            'failed_records' => 0,
            'errors' => null,
            'started_at' => null,
            'completed_at' => null,
        ];
    }

    /**
     * Указать, что запрос находится в обработке.
     */
    public function processing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BatchRequestStatus::PROCESSING,
            'started_at' => now(),
        ]);
    }

    /**
     * Указать, что запрос завершен.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BatchRequestStatus::COMPLETED,
            'started_at' => now()->subMinutes(5),
            'completed_at' => now(),
            'processed_records' => $attributes['total_records'] ?? 1,
        ]);
    }

    /**
     * Указать, что запрос завершился с ошибкой.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BatchRequestStatus::FAILED,
            'started_at' => now()->subMinutes(5),
            'completed_at' => now(),
            'errors' => ['Ошибка обработки пакета'],
            'failed_records' => $attributes['total_records'] ?? 1,
        ]);
    }

    /**
     * Указать количество записей.
     */
    public function withRecords(int $count): static
    {
        $payload = [];
        for ($i = 0; $i < $count; $i++) {
            $payload[] = [
                'guid' => $this->faker->uuid(),
                'name' => $this->faker->company(),
                'inn' => $this->faker->numerify('##########'),
            ];
        }

        return $this->state(fn (array $attributes) => [
            'payload' => $payload,
            'total_records' => $count,
        ]);
    }

    /**
     * Указать конкретный checksum.
     */
    public function withChecksum(string $checksum): static
    {
        return $this->state(fn (array $attributes) => [
            'checksum' => $checksum,
        ]);
    }
}
