<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class MinLength implements Rule
{
    public function __construct(private int $length = 1) {}

    public function validate(mixed $value): bool
    {
        return mb_strlen($value) >= $this->length;
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.min.string', ['attribute' => $attribute, 'min' => $this->length]);
    }
}
