<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\DataTransferObjects;

final class Person
{
    public function __construct(
        public string $guid,
        public ?string $first_name,
        public ?string $last_name,
        public ?string $middle_name,
        public ?string $organization_id,
        public ?string $department_name,
        public ?string $position,
        public ?string $city,
        public ?string $mobile_phone,
        public ?string $work_phone,
        public ?string $work_email,
        public ?string $mdm_key,
    ) {}
}
