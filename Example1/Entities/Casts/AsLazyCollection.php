<?php

namespace App\Services\Example1\Entities\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\LazyCollection;

class AsLazyCollection implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): LazyCollection
    {
        $value = $value ?? json_encode('');
        return LazyCollection::make(function () use ($value) {
            foreach (json_decode($value, true) as $item) {
                yield $item;
            }
        });
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): string
    {
        return json_encode($value);
    }
}
