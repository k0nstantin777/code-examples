<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\Invoice;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|Invoice getById(string|int $id, array $columns = ['*'])
 * @method null|Invoice getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, Invoice> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, Invoice> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method Invoice create(array $data)
 * @method Invoice update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface InvoiceRepository extends Repository {}
