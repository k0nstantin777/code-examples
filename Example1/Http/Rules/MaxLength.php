<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class MaxLength implements Rule
{
    public function __construct(private int $maxLength = 1) {}

    public function validate(mixed $value): bool
    {
        return mb_strlen($value) <= $this->maxLength;
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.max.string', ['attribute' => $attribute, 'max' => $this->maxLength]);
    }
}
