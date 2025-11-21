<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\BatchRequest;

use App\Services\Example1\Entities\Enums\BatchRequestStatus;
use App\Services\Example1\Entities\Models\BatchRequest;
use App\Services\Example1\Entities\Repositories\BatchRequestRepository;
use Throwable;

final readonly class MarkAsFailedCommand
{
    public function __construct(
        private BatchRequestRepository $repository,
    ) {}

    /**
     * @throws Throwable
     */
    public function execute(string $id, array $errors): BatchRequest
    {
        return \transaction(fn () => $this->repository->update($id, [
            'status' => BatchRequestStatus::FAILED,
            'errors' => $errors,
            'completed_at' => now(),
        ]));
    }
}
