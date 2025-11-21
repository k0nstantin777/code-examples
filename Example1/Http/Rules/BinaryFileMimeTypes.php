<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final readonly class BinaryFileMimeTypes implements Rule
{
    public function __construct(
        private array $mimeTypes,
    ) {}

    public function validate(mixed $value): bool
    {
        $mimeType = get_binary_mime_type($value);

        return in_array($mimeType, $this->mimeTypes);
    }

    public function getErrorMessage(string $attribute): string
    {
        return 'Поле '.$attribute.' должно быть одним из MimeType: '.implode(',', $this->mimeTypes);
    }
}
