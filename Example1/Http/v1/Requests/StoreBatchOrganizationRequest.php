<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Requests;

use App\Services\Example1\Http\DataTransferObjects\BatchDto;
use App\Services\Example1\Http\DataTransferObjects\Organization;
use App\Services\Example1\Http\Requests\StoreBatchItemsFormRequest;
use App\Services\Example1\Http\Rules\DistinctInCollection;
use App\Services\Example1\Http\Rules\IsString;
use App\Services\Example1\Http\Rules\MaxLength;
use App\Services\Example1\Http\Rules\MinLength;
use App\Services\Example1\Http\Rules\Nullable;
use App\Services\Example1\Http\Rules\RegExp;
use App\Services\Example1\Http\Rules\Required;
use App\Services\Example1\Http\Rules\Uuid;

class StoreBatchOrganizationRequest extends StoreBatchItemsFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'items' => ['bail', 'required', 'array', 'min:1', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...parent::attributes(),
            'items' => 'Организации',
        ];
    }

    protected function itemRules(): array
    {
        return [
            'guid' => [new Required, new Uuid],
            'mdm_key' => [new Nullable, new Uuid],
            'name' => [new Required, new IsString, new MinLength(2), new MaxLength(255)],
            'inn' => [new Required, new IsString, new RegExp('/^\d{10}$|^\d{12}$/')],
            'okved' => [new Nullable, new IsString, new RegExp('/^\d{2}(\.\d{1,2}){0,2}$/')],
            'oktmo' => [new Nullable, new IsString, new RegExp('/^\d{8}$|^\d{11}$/')],
            'kpp' => [new Nullable, new IsString, new RegExp('/^\d{9}$/')],
            'ogrn' => [new Nullable, new IsString, new RegExp('/^\d{13}$|^\d{15}$/')],
        ];
    }

    protected function itemCollectionRules(): array
    {
        return [
            'guid' => [new DistinctInCollection],
            'mdm_key' => [new DistinctInCollection],
        ];
    }

    protected function getItemsAttributes(): array
    {
        return [
            'guid' => 'GUID Организации #:position',
            'mdm_key' => 'MDM key Организации #:position',
            'name' => 'Наименование Организации #:position',
            'inn' => 'ИНН Организации #:position',
            'okved' => 'ОКВЭД Организации #:position',
            'oktmo' => 'ОКТМО Организации #:position',
            'kpp' => 'КПП Организации #:position',
            'ogrn' => 'ОГРН Организации #:position',
        ];
    }

    public function getDto(): BatchDto
    {
        $items = array_map(function (array $item) {
            return new Organization(
                guid: $item['guid'],
                name: $item['name'],
                inn: $item['inn'],
                okved: $item['okved'] ?? null,
                kpp: $item['kpp'] ?? null,
                ogrn: $item['ogrn'] ?? null,
                oktmo: $item['oktmo'] ?? null,
                mdm_key: $item['mdm_key'] ?? null,
            );
        }, $this->get('items'));

        return new BatchDto(
            items: $items,
            checksum: $this->get('checksum')
        );
    }
}
