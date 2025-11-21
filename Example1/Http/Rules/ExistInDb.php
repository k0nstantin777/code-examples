<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Rules;

use Illuminate\Support\Facades\DB;

final class ExistInDb extends RuleCollection
{
    public function __construct(
        private readonly string $table,
        private readonly string $column,
    ) {}

    public function validate(): bool
    {
        $existing = DB::table($this->table)
            ->whereIn($this->column, array_keys($this->values))
            ->pluck($this->column, $this->column);

        foreach ($this->values as $value => $indexes) {
            if (! isset($existing[$value])) {
                foreach ($indexes as $i) {
                    $this->errorIndexes[] = $i;
                }
            }
        }

        return empty($this->errorIndexes);
    }

    public function getErrorMessage(string $attribute): string
    {
        return __('validation.exists', ['attribute' => $attribute]);
    }
}
