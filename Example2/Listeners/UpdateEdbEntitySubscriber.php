<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Listeners;

use App\Integrations\EsNsi\Services\EsNsiWriter;
use App\Services\Example1\Events\ContractUpdated;
use App\Services\Example1\Events\CounterpartyUpdated;
use App\Services\Example1\Events\EmployeeUpdated;
use App\Services\Example1\Events\InvoiceUpdated;
use App\Services\Example1\Events\OrganizationUpdated;
use App\Services\Example1\Events\PersonUpdated;

final readonly class UpdateEdbEntitySubscriber
{
    public function __construct(private EsNsiWriter $esNsiWriter) {}

    public function resendOrganization(OrganizationUpdated $event): void
    {
        $this->esNsiWriter->markAsNeedResend($event->organization);
    }

    public function resendCounterparty(CounterpartyUpdated $event): void
    {
        $this->esNsiWriter->markAsNeedResend($event->counterparty);
    }

    public function resendContract(ContractUpdated $event): void
    {
        $this->esNsiWriter->markAsNeedResend($event->contract);
    }

    public function resendInvoice(InvoiceUpdated $event): void
    {
        $this->esNsiWriter->markAsNeedResend($event->invoice);
    }

    public function resendEmployee(EmployeeUpdated $event): void
    {
        $this->esNsiWriter->markAsNeedResend($event->employee);
    }

    public function resendPerson(PersonUpdated $event): void
    {
        $this->esNsiWriter->markAsNeedResend($event->person);
    }

    public function subscribe(): array
    {
        return [
            OrganizationUpdated::class => 'resendOrganization',
            CounterpartyUpdated::class => 'resendCounterparty',
            ContractUpdated::class => 'resendContract',
            InvoiceUpdated::class => 'resendInvoice',
            EmployeeUpdated::class => 'resendEmployee',
            PersonUpdated::class => 'resendPerson',
        ];
    }
}
