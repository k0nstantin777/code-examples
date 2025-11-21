<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\Person;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|Person getById(string|int $id, array $columns = ['*'])
 * @method null|Person getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, Person> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, Person> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method Person create(array $data)
 * @method Person update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface PersonRepository extends Repository {}
