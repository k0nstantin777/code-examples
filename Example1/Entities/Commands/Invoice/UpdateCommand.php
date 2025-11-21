<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\Invoice;

use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Repositories\InvoiceRepository;
use App\Services\Example1\Events\InvoiceUpdated;
use Illuminate\Contracts\Events\Dispatcher;
use Throwable;

final readonly class UpdateCommand
{
    public function __construct(
        private InvoiceRepository $repository,
        private Dispatcher $dispatcher,
    ) {}

    /**
     * @param array{
     *     contract_guid?: string,
     *     organization_guid?: string|null,
     *     counterparty_guid?: string|null,
     *     organization_inn?: string|null,
     *     counterparty_inn?: string|null,
     *     number?: string,
     *     date?: string,
     *     paid?: bool,
     *     currency?: string,
     *     amount?: float,
     * } $data
     *
     * @throws Throwable
     */
    public function execute(string $guid, array $data): Invoice
    {
        /** @var Invoice $model */
        $model = \transaction(fn () => $this->repository->update($guid, $data));

        if ($model->wasChanged()) {
            $this->dispatcher->dispatch(new InvoiceUpdated(
                $model,
                $model->getPrevious(),
            ));
        }

        return $model;
    }
}
