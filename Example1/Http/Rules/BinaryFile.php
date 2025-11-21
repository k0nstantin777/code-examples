<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class BinaryFile implements Rule
{
    public function validate(mixed $value): bool
    {
        return \is_binary_string($value) || \is_hex_string($value);
    }

    public function getErrorMessage(string $attribute): string
    {
        return 'Поле '.$attribute.' должно содержать бинарное представление файла';
    }
}
