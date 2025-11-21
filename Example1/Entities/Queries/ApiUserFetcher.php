<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Queries;

use App\Services\Example1\Entities\Repositories\ApiUserRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

final readonly class ApiUserFetcher
{
    private const int DEFAULT_LIMIT = 100;

    private const int DEFAULT_OFFSET = 0;

    private const string SORT_COLUMN = 'created_at';

    private const string SORT_DIRECTION = 'desc';

    public function __construct(private ApiUserRepository $repository) {}

    /**
     * @param array{
     *     username?:string|null,
     *     limit?: int|null,
     *     offset?: int|null,
     *     sortBy?:string|null,
     *     sortDirection?:string|null,
     * } $searchParams
     */
    public function search(array $searchParams, bool $lazy = false): Collection|LazyCollection
    {
        $dto = $this->prepareSearchCollectionDto($searchParams);

        return $lazy ? $this->repository->lazySearch($dto) : $this->repository->search($dto);
    }

    /**
     * @param array{
     *     username?:string|null,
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

        if (isset($searchParams['username'])) {
            $where[] = ['username', $searchParams['username']];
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
