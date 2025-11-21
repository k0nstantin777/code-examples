<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories;

use App\Services\Example1\Entities\Models\Attachment;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use RootCode\StorageRepository\Contracts\Repository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;

/**
 * @method null|Attachment getById(string|int $id, array $columns = ['*'])
 * @method null|Attachment getByColumn (mixed $value, string $column = 'id', array $columns = ['*'])
 * @method Collection<int, Attachment> search(SearchCollectionDto $dto)
 * @method LazyCollection<int, Attachment> lazySearch(SearchCollectionDto $dto)
 * @method int count(SearchCollectionDto $dto)
 * @method Attachment create(array $data)
 * @method Attachment update(string|int $id, array $data)
 * @method int bulkUpdate(array $ids, array $data)
 * @method bool delete(string|int $id)
 */
interface AttachmentRepository extends Repository {}
