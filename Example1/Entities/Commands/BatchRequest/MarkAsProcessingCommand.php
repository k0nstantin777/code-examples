<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\BatchRequest;

use App\Services\Example1\Entities\Enums\BatchRequestStatus;
use App\Services\Example1\Entities\Models\BatchRequest;
use App\Services\Example1\Entities\Repositories\BatchRequestRepository;
use Throwable;

final readonly class MarkAsProcessingCommand
{
    public function __construct(
        private BatchRequestRepository $repository,
    ) {}

    /**
     * @throws Throwable
     */
    public function execute(string $id): BatchRequest
    {
        return \transaction(fn () => $this->repository->update($id, [
            'status' => BatchRequestStatus::PROCESSING,
            'started_at' => now(),
        ]));
    }
}
