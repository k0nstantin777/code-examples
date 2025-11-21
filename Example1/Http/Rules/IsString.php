<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class IsString implements Rule
{
    public function validate(mixed $value): bool
    {
        return is_string($value);
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.string', ['attribute' => $attribute]);
    }
}
