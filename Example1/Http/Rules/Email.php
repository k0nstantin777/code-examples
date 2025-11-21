<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class Email implements Rule
{
    public function validate(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) === $value;
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.email', ['attribute' => $attribute]);
    }
}
