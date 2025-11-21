<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Repositories\ContractRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class ContractEloquentRepository extends BaseEloquentRepository implements ContractRepository
{
    protected function getModel(): Model
    {
        return Contract::make();
    }
}
