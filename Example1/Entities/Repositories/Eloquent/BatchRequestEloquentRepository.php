<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\BatchRequest;
use App\Services\Example1\Entities\Repositories\BatchRequestRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class BatchRequestEloquentRepository extends BaseEloquentRepository implements BatchRequestRepository
{
    protected function getModel(): Model
    {
        return BatchRequest::make();
    }
}
