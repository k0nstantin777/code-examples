<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class Nullable implements Rule
{
    public function validate(mixed $value, ...$options): bool
    {
        return true;
    }

    public function getErrorMessage(string $attribute): string
    {
        return '';
    }
}
