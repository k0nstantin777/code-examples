<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class Uuid implements Rule
{
    private const string UUID_PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';

    public function validate(mixed $value): bool
    {
        return preg_match(self::UUID_PATTERN, $value) === 1;
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.uuid', ['attribute' => $attribute]);
    }
}
