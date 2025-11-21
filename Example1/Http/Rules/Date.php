<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

use DateTime;

final readonly class Date implements Rule
{
    public function __construct(
        private string $format = 'Y-m-d',
    ) {}

    public function validate(mixed $value): bool
    {
        return DateTime::createFromFormat($this->format, $value) !== false;
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.date', ['attribute' => $attribute]);
    }
}
