<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\ApiUser;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|ApiUser getById(string|int $id, array $columns = ['*'])
 * @method null|ApiUser getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, ApiUser> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, ApiUser> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method ApiUser create(array $data)
 * @method ApiUser update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface ApiUserRepository extends Repository {}
