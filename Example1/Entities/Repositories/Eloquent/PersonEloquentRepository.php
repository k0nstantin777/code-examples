<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\Person;
use App\Services\Example1\Entities\Repositories\PersonRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class PersonEloquentRepository extends BaseEloquentRepository implements PersonRepository
{
    protected function getModel(): Model
    {
        return Person::make();
    }
}
