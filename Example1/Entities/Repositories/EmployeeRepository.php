<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\Employee;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|Employee getById(string|int $id, array $columns = ['*'])
 * @method null|Employee getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, Employee> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, Employee> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method Employee create(array $data)
 * @method Employee update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface EmployeeRepository extends Repository {}
