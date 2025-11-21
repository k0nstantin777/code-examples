<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Repositories\InvoiceRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class InvoiceEloquentRepository extends BaseEloquentRepository implements InvoiceRepository
{
    protected function getModel(): Model
    {
        return Invoice::make();
    }
}
