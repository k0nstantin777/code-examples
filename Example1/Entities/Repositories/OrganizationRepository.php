<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\Organization;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|Organization getById(string|int $id, array $columns = ['*'])
 * @method null|Organization getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, Organization> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, Organization> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method Organization create(array $data)
 * @method Organization update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface OrganizationRepository extends Repository {}
