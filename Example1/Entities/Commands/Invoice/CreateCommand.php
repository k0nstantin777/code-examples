<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\Invoice;

use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Repositories\InvoiceRepository;
use App\Services\Example1\Events\InvoiceCreated;
use Illuminate\Contracts\Events\Dispatcher;
use Throwable;

final readonly class CreateCommand
{
    public function __construct(
        private InvoiceRepository $repository,
        private Dispatcher $dispatcher,
    ) {}

    /**
     * @param array{
     *     guid: string,
     *     contract_guid: string,
     *     organization_guid?: string|null,
     *     counterparty_guid?: string|null,
     *     organization_inn?: string|null,
     *     counterparty_inn?: string|null,
     *     number: string,
     *     date: string,
     *     paid: bool,
     *     currency: string,
     *     amount: float,
     *     mdm_key?: string|null,
     * } $data
     *
     * @throws Throwable
     */
    public function execute(array $data): Invoice
    {
        /** @var Invoice $model */
        $model = \transaction(fn () => $this->repository->create([
            'guid' => $data['guid'],
            'contract_guid' => $data['contract_guid'],
            'organization_guid' => $data['organization_guid'] ?? null,
            'counterparty_guid' => $data['counterparty_guid'] ?? null,
            'organization_inn' => $data['organization_inn'] ?? null,
            'counterparty_inn' => $data['counterparty_inn'] ?? null,
            'number' => $data['number'],
            'date' => $data['date'],
            'paid' => $data['paid'],
            'currency' => $data['currency'],
            'amount' => $data['amount'],
        ]));

        $this->dispatcher->dispatch(new InvoiceCreated($model));

        return $model;
    }
}
