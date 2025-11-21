<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

abstract class RuleCollection
{
    protected array $errorIndexes = [];
    /**
     * @var array<array-key, array<int,int>>
     */
    protected array $values = [];

    public function collect(mixed $value, int $index): void
    {
        $this->values[$value][] = $index;
    }

    public function getErrorIndexes(): array
    {
        return $this->errorIndexes;
    }

    abstract public function validate(): bool;

    abstract public function getErrorMessage(string $attribute): string;
}
