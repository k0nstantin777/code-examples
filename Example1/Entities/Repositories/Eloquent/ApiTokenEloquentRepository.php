<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\ApiToken;
use App\Services\Example1\Entities\Repositories\ApiTokenRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class ApiTokenEloquentRepository extends BaseEloquentRepository implements ApiTokenRepository
{
    protected function getModel(): Model
    {
        return ApiToken::make();
    }
}
