<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class Boolean implements Rule
{
    public function validate(mixed $value): bool
    {
        return is_bool($value) || (is_int($value) && in_array($value, [0, 1]));
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.boolean', ['attribute' => $attribute]);
    }
}
