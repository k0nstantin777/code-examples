<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Queries;

use App\Services\Example1\Entities\Enums\BatchRequestStatus;
use App\Services\Example1\Entities\Models\BatchRequest;
use App\Services\Example1\Entities\Repositories\BatchRequestRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

final readonly class BatchRequestFetcher
{
    private const int DEFAULT_LIMIT = 100;

    private const int DEFAULT_OFFSET = 0;

    private const string SORT_COLUMN = 'created_at';

    private const string SORT_DIRECTION = 'desc';

    public function __construct(private BatchRequestRepository $repository) {}

    /**
     * @param array{
     *     id?:array|string|null,
     *     status?:BatchRequestStatus|null,
     *     entity_type?:class-string|null,
     *     checksum?:string|null,
     *     limit?: int|null,
     *     offset?: int|null,
     *     sortBy?:string|null,
     *     sortDirection?:string|null,
     * } $searchParams
     * @return Collection<int,BatchRequest>|LazyCollection<int,BatchRequest>
     */
    public function search(array $searchParams, bool $lazy = false): Collection|LazyCollection
    {
        $dto = $this->prepareSearchCollectionDto($searchParams);

        return $lazy ? $this->repository->lazySearch($dto) : $this->repository->search($dto);
    }

    /**
     * @param array{
     *     id?:array|string|null,
     *     status?:BatchRequestStatus|array<int,BatchRequestStatus>|null,
     *     entity_type?:class-string|null,
     *     checksum?:string|null,
     *     limit?: int|null,
     *     offset?: int|null,
     *     sortBy?:string|null,
     *     sortDirection?:string|null,
     * } $searchParams
     */
    public function exists(array $searchParams): bool
    {
        return $this->repository->exists($this->prepareSearchCollectionDto($searchParams));
    }

    /**
     * @param array{
     *     id?:array|string|null,
     *     status?:BatchRequestStatus|null,
     *     entity_type?:class-string|null,
     *     checksum?:string|null,
     *     limit?: int|null,
     *     offset?: int|null,
     *     sortBy?:string|null,
     *     sortDirection?:string|null,
     * } $searchParams
     */
    private function prepareSearchCollectionDto(array $searchParams): SearchCollectionDto
    {
        $where = [];
        $scopes = [];

        if (isset($searchParams['id'])) {
            $where[] = ['id', $searchParams['id']];
        }

        if (isset($searchParams['status'])) {
            $values = is_array($searchParams['status']) ? $searchParams['status'] : [$searchParams['status']];
            $where[] = ['status', array_map(static fn (BatchRequestStatus $status) => $status->value, $values)];
        }

        if (isset($searchParams['entity_type'])) {
            $where[] = ['entity_type', $searchParams['entity_type']];
        }

        if (isset($searchParams['checksum'])) {
            $where[] = ['checksum', $searchParams['checksum']];
        }

        return new SearchCollectionDto(
            where: $where,
            offset: $searchParams['offset'] ?? self::DEFAULT_OFFSET,
            limit: $searchParams['limit'] ?? self::DEFAULT_LIMIT,
            scopes: $scopes,
            sortBy: $searchParams['sortBy'] ?? self::SORT_COLUMN,
            sortDirection: $searchParams['sortDirection'] ?? self::SORT_DIRECTION,
        );
    }
}
