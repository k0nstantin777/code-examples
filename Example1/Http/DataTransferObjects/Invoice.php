<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\DataTransferObjects;

use Carbon\CarbonInterface;

final class Invoice
{
    public function __construct(
        public string $guid,
        public string $contract_guid,
        public string $number,
        public CarbonInterface $date,
        public bool $paid,
        public string $currency,
        public float $amount,
        public ?string $organization_guid = null,
        public ?string $counterparty_guid = null,
        public ?string $organization_inn = null,
        public ?string $counterparty_inn = null,
    ) {}
}
