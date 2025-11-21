<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

interface Rule
{
    public function validate(mixed $value): bool;
    public function getErrorMessage(string $attribute): string;
}
