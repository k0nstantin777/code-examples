<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\DataTransferObjects;

final class BatchDto
{
    /**
     * @param  array<int, Organization|Counterparty|Contract|Invoice|Employee|Person>  $items
     */
    public function __construct(
        public array $items,
        public string $checksum,
    ) {}
}
