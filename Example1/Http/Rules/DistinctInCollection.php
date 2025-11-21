<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

final class DistinctInCollection extends RuleCollection
{
    public function validate(): bool
    {
        foreach ($this->values as $indexes) {
            if (count($indexes) > 1) {
                foreach ($indexes as $index) {
                    $this->errorIndexes[] = $index;
                }
            }
        }

        return empty($this->errorIndexes);
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.distinct', ['attribute' => $attribute]);
    }
}
