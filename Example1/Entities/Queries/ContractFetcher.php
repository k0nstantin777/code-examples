<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Queries;

use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Repositories\ContractRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

final readonly class ContractFetcher
{
    private const int DEFAULT_LIMIT = 100;

    private const int DEFAULT_OFFSET = 0;

    private const string SORT_COLUMN = 'created_at';

    private const string SORT_DIRECTION = 'desc';

    public function __construct(private ContractRepository $repository) {}

    /**
     * @param array{
     *     guid?:array|string|null,
     *     organization_guid?:string|null,
     *     counterparty_guid?:string|null,
     *     limit?: int|null,
     *     offset?: int|null,
     *     sortBy?:string|null,
     *     sortDirection?:string|null,
     * } $searchParams
     * @return Collection<int, Contract>|LazyCollection<int,Contract>
     */
    public function search(array $searchParams, bool $lazy = false): Collection|LazyCollection
    {
        $dto = $this->prepareSearchCollectionDto($searchParams);

        return $lazy ? $this->repository->lazySearch($dto) : $this->repository->search($dto);
    }

    /**
     * @param array{
     *     guid?:array|string|null,
     *     organization_guid?:string|null,
     *     counterparty_guid?:string|null,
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
     *     guid?:array|string|null,
     *     organization_guid?:string|null,
     *     counterparty_guid?:string|null,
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

        if (isset($searchParams['guid'])) {
            $where[] = ['guid', $searchParams['guid']];
        }

        if (isset($searchParams['organization_guid'])) {
            $where[] = ['organization_guid', $searchParams['organization_guid']];
        }

        if (isset($searchParams['counterparty_guid'])) {
            $where[] = ['counterparty_guid', $searchParams['counterparty_guid']];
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
