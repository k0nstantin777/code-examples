<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class BinaryFileMaxSize implements Rule
{
    public function __construct(
        private int $maxSizeBytes,
    ) {}

    public function validate(mixed $value): bool
    {
        $binaryString = to_binary_string($value);

        return $binaryString !== false && strlen($value) <= $this->maxSizeBytes;
    }

    public function getErrorMessage(string $attribute): string
    {
        return 'Поле '.$attribute.' превышает допустимый размер файла ('.$this->maxSizeBytes / 1024 .' Кбайт)';
    }
}
