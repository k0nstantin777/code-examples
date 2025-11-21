<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Entities\Repositories\OrganizationRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class OrganizationEloquentRepository extends BaseEloquentRepository implements OrganizationRepository
{
    protected function getModel(): Model
    {
        return Organization::make();
    }
}
