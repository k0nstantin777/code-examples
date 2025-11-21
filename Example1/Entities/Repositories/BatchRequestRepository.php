<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\BatchRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|BatchRequest getById(string|int $id, array $columns = ['*'])
 * @method null|BatchRequest getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, BatchRequest> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, BatchRequest> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method BatchRequest create(array $data)
 * @method BatchRequest update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface BatchRequestRepository extends Repository {}
