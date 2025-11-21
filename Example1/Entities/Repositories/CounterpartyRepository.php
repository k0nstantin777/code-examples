<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\Counterparty;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|Counterparty getById(string|int $id, array $columns = ['*'])
 * @method null|Counterparty getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, Counterparty> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, Counterparty> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method Counterparty create(array $data)
 * @method Counterparty update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface CounterpartyRepository extends Repository {}
