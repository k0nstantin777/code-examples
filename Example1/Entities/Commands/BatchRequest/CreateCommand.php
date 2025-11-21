<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\BatchRequest;

use App\Services\Example1\Entities\Models\BatchRequest;
use App\Services\Example1\Entities\Repositories\BatchRequestRepository;
use Throwable;

final readonly class CreateCommand
{
    public function __construct(
        private BatchRequestRepository $repository,
    ) {}

    /**
     * @param array{
     *     entity_type:class-string,
     *     payload: array,
     *     checksum: string,
     *     total_records: int,
     * } $data
     *
     * @throws Throwable
     */
    public function execute(array $data): BatchRequest
    {
        return \transaction(fn () => $this->repository->create([
            'entity_type' => $data['entity_type'],
            'payload' => $data['payload'],
            'checksum' => $data['checksum'],
            'total_records' => $data['total_records'],
        ]));
    }
}
