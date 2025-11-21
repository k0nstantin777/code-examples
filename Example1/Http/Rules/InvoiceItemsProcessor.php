<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

use App\Services\Example1\Entities\Commands\Invoice\CreateCommand;
use App\Services\Example1\Entities\Commands\Invoice\UpdateCommand;
use App\Services\Example1\Entities\Queries\InvoiceFetcher;
use App\Services\Example1\Services\BatchRequestItemsProcessors\ItemsProcessor;
use Illuminate\Support\Carbon;
use Illuminate\Support\LazyCollection;
use Throwable;

final readonly class InvoiceItemsProcessor implements ItemsProcessor
{
    public function __construct(
        private CreateCommand $createInvoiceCommand,
        private UpdateCommand $updateInvoiceCommand,
        private InvoiceFetcher $invoiceFetcher,
    ) {}

    /**
     * @param LazyCollection<int,array{
     *     guid: string,
     *     contract_guid: string,
     *     organization_guid: string|null,
     *     counterparty_guid: string|null,
     *     organization_inn: string|null,
     *     counterparty_inn: string|null,
     *     number: string,
     *     date: Carbon|string,
     *     paid: bool,
     *     currency: string,
     *     amount: float,
     * }> $items
     *
     * @throws Throwable
     */
    public function process(LazyCollection $items): void
    {
        foreach ($items as $invoiceData) {
            if ($this->isValid($invoiceData) === false) {
                continue;
            }
            if ($this->exists($invoiceData['guid'])) {
                $this->updateInvoiceCommand->execute($invoiceData['guid'], $this->map($invoiceData));
            } else {
                $this->createInvoiceCommand->execute($this->map($invoiceData));
            }
        }
    }

    private function exists(string $guid): bool
    {
        return $this->invoiceFetcher->exists([
            'guid' => $guid,
        ]);
    }

    private function isValid(array $data): bool
    {
        return isset(
            $data['guid'],
            $data['contract_guid'],
            $data['number'],
            $data['date'],
            $data['currency'],
            $data['amount']
        );
    }

    /**
     * @param array{
     *     guid: string,
     *     contract_guid: string,
     *     organization_guid: string|null,
     *     counterparty_guid: string|null,
     *     organization_inn: string|null,
     *     counterparty_inn: string|null,
     *     number: string,
     *     date: Carbon|string,
     *     paid: bool,
     *     currency: string,
     *     amount: float,
     * } $data
     */
    private function map(array $data): array
    {
        return [
            'guid' => $data['guid'],
            'contract_guid' => $data['contract_guid'],
            'organization_guid' => $data['organization_guid'] ?? null,
            'counterparty_guid' => $data['counterparty_guid'] ?? null,
            'organization_inn' => $data['organization_inn'] ?? null,
            'counterparty_inn' => $data['counterparty_inn'] ?? null,
            'number' => $data['number'],
            'date' => $data['date'] instanceof Carbon ? $data['date'] : Carbon::parse($data['date']),
            'paid' => (bool) ($data['paid'] ?? false),
            'currency' => $data['currency'],
            'amount' => $data['amount'],
        ];
    }
}
