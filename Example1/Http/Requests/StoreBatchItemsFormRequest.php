<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Requests;

use App\Services\Example1\Http\Rules\Nullable;
use App\Services\Example1\Http\Rules\Rule;
use App\Services\Example1\Http\Rules\RuleCollection;
use Illuminate\Validation\Validator;

abstract class StoreBatchItemsFormRequest extends StoreBatchFormRequest
{
    public function withValidator(Validator $validator): void
    {
        if ($validator->errors()->isNotEmpty()) {
            return;
        }

        $validator->after(fn (Validator $v) => $this->validateItems($v));
    }

    protected function validateItems(Validator $validator): void
    {
        $items = $this->getItems();
        $errors = [];
        $attributes = $this->getItemsAttributes();

        if (! is_iterable($items)) {
            return;
        }

        $itemRules = $this->itemRules();
        $itemCollectionRules = $this->itemCollectionRules();
        $itemsRules = array_merge_recursive($itemRules, $itemCollectionRules);
        foreach ($items as $i => $item) {
            $p = $i + 1;

            if (! is_array($item)) {
                $errors["items.{$i}"] = "Элемент #{$p} должен быть массивом.";

                continue;
            }

            foreach ($itemsRules as $property => $rules) {
                $value = $item[$property] ?? null;
                foreach ($rules as $rule) {
                    /** @var Rule $rule */
                    if ($value === null && $rule instanceof Nullable) {
                        break;
                    }

                    if ($rule instanceof Rule) {
                        if ($rule->validate($value) === false) {
                            $errors["items.{$i}.".$property] = $rule->getErrorMessage(
                                str_replace(':position', (string) $p, $attributes[$property])
                            );
                            break; // после первой ошибки выходим
                        }
                    } elseif ($rule instanceof RuleCollection) {
                        $rule->collect($value, $i);
                    }
                }
            }
        }

        foreach ($errors as $key => $message) {
            $validator->errors()->add($key, $message);
        }

        if (! empty($errors)) {
            return;
        }

        $this->validateRuleCollections($validator, $itemCollectionRules);
    }

    /**
     * @param  RuleCollection  $rules
     */
    protected function validateRuleCollections(Validator $validator, array $rules): void
    {
        foreach ($rules as $property => $propertyRules) {
            foreach ($propertyRules as $rule) {
                if ($rule->validate() === true) {
                    continue;
                }
                foreach ($rule->getErrorIndexes() as $errorIndex) {
                    $itemsAttribute = "items.{$errorIndex}.".$property;
                    $errorMessage = $this->getItemsAttributes()[$property] ?? $itemsAttribute;
                    $validator->errors()->add(
                        $itemsAttribute,
                        $rule->getErrorMessage(
                            str_replace(':position', (string) ($errorIndex + 1), $errorMessage)
                        )
                    );
                }
            }
        }
    }

    protected function getItems(): \Generator
    {
        foreach ($this->get('items', []) as $item) {
            yield $item;
        }
    }

    abstract protected function itemRules(): array;

    abstract protected function itemCollectionRules(): array;

    abstract protected function getItemsAttributes(): array;
}
