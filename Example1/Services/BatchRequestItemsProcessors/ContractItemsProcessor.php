<?php

declare(strict_types=1);

namespace App\Services\Example1\Services\BatchRequestItemsProcessors;

use App\Services\Example1\Entities\Commands\Contract\CreateCommand;
use App\Services\Example1\Entities\Commands\Contract\UpdateCommand;
use App\Services\Example1\Entities\Queries\ContractFetcher;
use Illuminate\Support\Carbon;
use Illuminate\Support\LazyCollection;
use Throwable;

final readonly class ContractItemsProcessor implements ItemsProcessor
{
    public function __construct(
        private CreateCommand $createContractCommand,
        private UpdateCommand $updateContractCommand,
        private ContractFetcher $contractFetcher,
    ) {}

    /**
     * @param LazyCollection<int,array{
     *     guid: string,
     *     number: string,
     *     date: Carbon|string,
     *     title?: string|null,
     *     organization_guid: string,
     *     counterparty_guid: string,
     *     mdm_key?: string|null,
     *     closed?: bool|null,
     *     signed?: bool|null,
     *     file?: string|null,
     *     expired?: Carbon|string|null,
     *     amount?: float|null,
     * }> $items
     *
     * @throws Throwable
     */
    public function process(LazyCollection $items): void
    {
        foreach ($items as $contractData) {
            if ($this->isValid($contractData) === false) {
                continue;
            }
            if ($this->exists($contractData['guid'])) {
                $this->updateContractCommand->execute($contractData['guid'], $this->map($contractData));
            } else {
                $this->createContractCommand->execute($this->map($contractData));
            }
        }
    }

    private function exists(string $guid): bool
    {
        return $this->contractFetcher->exists([
            'guid' => $guid,
        ]);
    }

    private function isValid(array $data): bool
    {
        return isset($data['guid'], $data['number'], $data['date'], $data['organization_guid'], $data['counterparty_guid']);
    }

    /**
     * @param array{
     *     guid: string,
     *     number: string,
     *     date: Carbon|string,
     *     title?: string|null,
     *     organization_guid: string,
     *     counterparty_guid: string,
     *     mdm_key?: string|null,
     *     closed?: bool|null,
     *     signed?: bool|null,
     *     file?: string|null,
     *     expired?: Carbon|string|null,
     *     amount?: float|null,
     * } $data
     */
    private function map(array $data): array
    {
        $expired = $data['expired'] ?? null;
        if ($expired !== null) {
            $expired = $expired instanceof Carbon ? $expired : Carbon::parse($expired);
        }

        return [
            'guid' => $data['guid'],
            'number' => $data['number'],
            'date' => $data['date'] instanceof Carbon ? $data['date'] : Carbon::parse($data['date']),
            'title' => $data['title'] ?? null,
            'organization_guid' => $data['organization_guid'],
            'counterparty_guid' => $data['counterparty_guid'],
            'mdm_key' => $data['mdm_key'] ?? null,
            'closed' => $data['closed'] ?? false,
            'signed' => $data['signed'] ?? false,
            'file' => $data['file'] ?? null,
            'expired' => $expired,
            'amount' => $data['amount'] ?? null,
        ];
    }
}
