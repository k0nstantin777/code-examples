<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\ApiUser;
use App\Services\Example1\Entities\Repositories\ApiUserRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class ApiUserEloquentRepository extends BaseEloquentRepository implements ApiUserRepository
{
    protected function getModel(): Model
    {
        return ApiUser::make();
    }
}
