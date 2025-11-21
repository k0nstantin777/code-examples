<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Queries;

use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Repositories\CounterpartyRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

final readonly class CounterpartyFetcher
{
    private const int DEFAULT_LIMIT = 100;

    private const int DEFAULT_OFFSET = 0;

    private const string SORT_COLUMN = 'created_at';

    private const string SORT_DIRECTION = 'desc';

    public function __construct(private CounterpartyRepository $repository) {}

    /**
     * @param array{
     *     guid?:array|string|null,
     *     name?:string|null,
     *     inn?:string|array<string>|null,
     *     limit?: int|null,
     *     offset?: int|null,
     *     sortBy?:string|null,
     *     sortDirection?:string|null,
     * } $searchParams
     * @return Collection<int, Counterparty>|LazyCollection<int,LazyCollection>
     */
    public function search(array $searchParams, bool $lazy = false): Collection|LazyCollection
    {
        $dto = $this->prepareSearchCollectionDto($searchParams);

        return $lazy ? $this->repository->lazySearch($dto) : $this->repository->search($dto);
    }

    /**
     * @param array{
     *     guid?:array|string|null,
     *     name?:string|null,
     *     inn?:string|array<string>|null,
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
     *     name?:string|null,
     *     inn?:string|array<string>|null,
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

        if (isset($searchParams['name'])) {
            $where[] = ['name', $searchParams['name']];
        }

        if (isset($searchParams['inn'])) {
            $where[] = ['inn', $searchParams['inn']];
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
