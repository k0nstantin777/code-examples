<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class Min implements Rule
{
    public function __construct(private int $min = 0) {}

    public function validate(mixed $value): bool
    {
        return is_numeric($value) && $value >= $this->min;
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.min.numeric', ['attribute' => $attribute, 'min' => $this->min]);
    }
}
