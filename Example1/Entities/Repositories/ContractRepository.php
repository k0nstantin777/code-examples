<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\Contract;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|Contract getById(string|int $id, array $columns = ['*'])
 * @method null|Contract getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, Contract> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, Contract> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method Contract create(array $data)
 * @method Contract update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface ContractRepository extends Repository {}
