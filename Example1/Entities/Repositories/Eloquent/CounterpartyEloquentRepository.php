<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Repositories\CounterpartyRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class CounterpartyEloquentRepository extends BaseEloquentRepository implements CounterpartyRepository
{
    protected function getModel(): Model
    {
        return Counterparty::make();
    }
}
