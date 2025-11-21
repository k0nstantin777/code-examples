<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\DataTransferObjects;

final class Counterparty
{
    public function __construct(
        public string $guid,
        public string $name,
        public string $inn,
        public ?string $okved = null,
        public ?string $kpp = null,
        public ?string $ogrn = null,
        public ?string $oktmo = null,
        public ?string $mdm_key = null,
    ) {}
}
