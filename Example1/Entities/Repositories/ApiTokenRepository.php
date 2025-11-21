<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\ApiToken;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|ApiToken getById(string|int $id, array $columns = ['*'])
 * @method null|ApiToken getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, ApiToken> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, ApiToken> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method ApiToken create(array $data)
 * @method ApiToken update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface ApiTokenRepository extends Repository {}
