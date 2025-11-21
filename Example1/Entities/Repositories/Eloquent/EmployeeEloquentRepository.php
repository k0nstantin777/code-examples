<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\Employee;
use App\Services\Example1\Entities\Repositories\EmployeeRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class EmployeeEloquentRepository extends BaseEloquentRepository implements EmployeeRepository
{
    protected function getModel(): Model
    {
        return Employee::make();
    }
}
