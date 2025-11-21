<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class Numeric implements Rule
{
    public function validate(mixed $value): bool
    {
        return is_numeric($value);
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.numeric', ['attribute' => $attribute]);
    }
}
