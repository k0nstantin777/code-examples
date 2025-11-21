<?php

declare(strict_types=1);

namespace App\Services\Example1\Services\BatchRequestItemsProcessors;

use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Models\Employee;
use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Entities\Models\Person;
use App\Services\Example1\Http\Rules\InvoiceItemsProcessor;

class ItemsProcessorFactory
{
    public function getProcessor(string $entityType): ItemsProcessor
    {
        $class = match ($entityType) {
            Organization::class => OrganizationItemsProcessor::class,
            Counterparty::class => CounterpartyItemsProcessor::class,
            Contract::class => ContractItemsProcessor::class,
            Invoice::class => InvoiceItemsProcessor::class,
            Employee::class => EmployeeItemsProcessor::class,
            Person::class => PersonItemsProcessor::class,
            default => '',
        };

        if (! class_exists($class)) {
            throw new \RuntimeException("ItemsProcessor Class $class does not exist");
        }

        return app($class);
    }
}
