<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class RegExp implements Rule
{
    public function __construct(
        public string $pattern,
    ) {}

    public function validate(mixed $value): bool
    {
        return preg_match($this->pattern, $value) === 1;
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.regex', ['attribute' => $attribute]);
    }
}
