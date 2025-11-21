<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class Required implements Rule
{
    public function validate(mixed $value): bool
    {
        return $value !== null && $value !== '';
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.required', ['attribute' => $attribute]);
    }
}
