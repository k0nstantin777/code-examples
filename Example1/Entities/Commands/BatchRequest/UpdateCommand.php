<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\BatchRequest;

use App\Services\Example1\Entities\Enums\BatchRequestStatus;
use App\Services\Example1\Entities\Models\BatchRequest;
use App\Services\Example1\Entities\Repositories\BatchRequestRepository;
use Illuminate\Support\Carbon;
use Throwable;

final readonly class UpdateCommand
{
    public function __construct(
        private BatchRequestRepository $repository,
    ) {}

    /**
     * @param array{
     *    status?:BatchRequestStatus|null,
     *    started_at?: Carbon|null,
     *    completed_at?: Carbon|null,
     *    processed_records?: int|null,
     *    failed_records?: string|null,
     *    errors?:array|null,
     * } $data
     * @throws Throwable
     */
    public function execute(string $id, array $data): BatchRequest
    {
        return \transaction(fn () => $this->repository->update($id, array_filter([
            'status' => $data['status'] ?? null,
            'started_at' => $data['started_at'] ?? null,
            'processed_records' => $data['processed_records'] ?? null,
            'failed_records' => $data['failed_records'] ?? null,
            'errors' => $data['errors'] ?? null,
            'completed_at' => $data['completed_at'] ?? null,
        ])));
    }
}
