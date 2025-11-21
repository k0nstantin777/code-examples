<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\DataTransferObjects;

use Carbon\CarbonInterface;

final class Contract
{
    public function __construct(
        public string $guid,
        public string $number,
        public CarbonInterface $date,
        public string $organization_guid,
        public string $counterparty_guid,
        public ?string $title,
        public bool $closed,
        public bool $signed,
        public ?string $file,
        public ?CarbonInterface $expired,
        public ?float $amount,
        public ?string $mdm_key = null,
    ) {}
}
