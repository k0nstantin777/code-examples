<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v2\Requests;

use App\Services\Example1\Http\DataTransferObjects\BatchDto;
use App\Services\Example1\Http\DataTransferObjects\Contract;
use App\Services\Example1\Http\DataTransferObjects\Counterparty;
use App\Services\Example1\Http\DataTransferObjects\Organization;
use App\Services\Example1\Http\Requests\StoreBatchItemsFormRequest;
use App\Services\Example1\Http\Rules\BinaryFile;
use App\Services\Example1\Http\Rules\BinaryFileMaxSize;
use App\Services\Example1\Http\Rules\BinaryFileMimeTypes;
use App\Services\Example1\Http\Rules\Boolean;
use App\Services\Example1\Http\Rules\Date;
use App\Services\Example1\Http\Rules\DistinctInCollection;
use App\Services\Example1\Http\Rules\IsString;
use App\Services\Example1\Http\Rules\MaxLength;
use App\Services\Example1\Http\Rules\Min;
use App\Services\Example1\Http\Rules\Nullable;
use App\Services\Example1\Http\Rules\Numeric;
use App\Services\Example1\Http\Rules\RegExp;
use App\Services\Example1\Http\Rules\Required;
use App\Services\Example1\Http\Rules\Uuid;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class StoreBatchContractRequest extends StoreBatchItemsFormRequest
{
    private BatchDto $organizationsBatchDto;

    private BatchDto $counterpartiesBatchDto;

    private BatchDto $contractsBatchDto;

    public function rules(): array
    {
        return [
            ...parent::rules(),
            'items' => ['required', 'array', 'min:1', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            ...parent::attributes(),
            'items' => 'Договоры',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        parent::withValidator($validator);

        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isEmpty()) {
                $this->fillDtos();
            }
        });
    }

    protected function itemRules(): array
    {
        return [
            'guid' => [new Required, new Uuid],
            'number' => [new Required, new IsString, new MaxLength(255)],
            'date' => [new Required, new Date(DATE_ATOM)],
            'title' => [new Nullable, new IsString, new MaxLength(255)],
            ...$this->getItemOrganizationRules('organization'),
            ...$this->getItemOrganizationRules('counterparty'),
            'closed' => [new Nullable, new Boolean],
            'signed' => [new Nullable, new Boolean],
            'file' => [
                new Nullable,
                new BinaryFile,
                new BinaryFileMaxSize(10 * 1024 * 1024),
                new BinaryFileMimeTypes([
                    'application/pdf', 'image/jpeg', 'image/gif', 'image/png', 'image/tiff',
                ]),
            ],
            'expired' => [new Nullable, new Date(DATE_ATOM)],
            'amount' => [new Nullable, new Numeric, new Min(0)],
        ];
    }

    private function getItemOrganizationRules(string $prefix): array
    {
        return [
            $prefix.'_guid' => [new Required, new Uuid],
            $prefix.'_inn' => [new Required, new IsString, new RegExp('/^\d{10}$|^\d{12}$/')],
            $prefix.'_okved' => [new Nullable, new IsString, new RegExp('/^\d{2}(\.\d{1,2}){0,2}$/')],
            $prefix.'_oktmo' => [new Nullable, new IsString, new RegExp('/^\d{8}$|^\d{11}$/')],
            $prefix.'_kpp' => [new Nullable, new IsString, new RegExp('/^\d{9}$/')],
            $prefix.'_ogrn' => [new Nullable, new IsString, new RegExp('/^\d{13}$|^\d{15}$/')],
        ];
    }

    private function getItemOrganizationAttributes(string $prefix, string $name): array
    {
        return [
            $prefix.'_guid' => 'GUID '.$name.' #:position',
            $prefix.'_inn' => 'ИНН '.$name.' #:position',
            $prefix.'_okved' => 'ОКВЭД '.$name.' #:position',
            $prefix.'_oktmo' => 'ОКТМО '.$name.' #:position',
            $prefix.'_kpp' => 'КПП '.$name.' #:position',
            $prefix.'_ogrn' => 'ОГРН '.$name.' #:position',
        ];
    }

    protected function itemCollectionRules(): array
    {
        return [
            'guid' => [new DistinctInCollection],
        ];
    }

    protected function getItemsAttributes(): array
    {
        return [
            'guid' => 'GUID договора #:position',
            'number' => 'Номер договора #:position',
            'date' => 'Дата договора #:position',
            'title' => 'Наименование договора #:position',
            'closed' => 'Статус закрытия договора #:position',
            'signed' => 'Статус подписания договора #:position',
            'file' => 'Файл договора #:position',
            'expired' => 'Срок действия договора #:position',
            'amount' => 'Сумма договора #:position',
            ...$this->getItemOrganizationAttributes('organization', 'организации'),
            ...$this->getItemOrganizationAttributes('counterparty', 'контрагента'),
        ];
    }

    public function getDto(): BatchDto
    {
        return $this->contractsBatchDto;
    }

    public function getContractsBatchDto(): BatchDto
    {
        return $this->getDto();
    }

    public function getOrganizationsBatchDto(): BatchDto
    {
        return $this->organizationsBatchDto;
    }

    public function getCounterpartiesBatchDto(): BatchDto
    {
        return $this->counterpartiesBatchDto;
    }

    public function fillDtos(): void
    {
        $contracts = [];
        $organizations = [];
        $counterparties = [];
        $checksum = $this->get('checksum');
        foreach ($this->getItems() as $item) {
            $expired = $item['expired'] ?? null;
            $file = $item['file'] ?? null;
            $contracts[] = new Contract(
                guid: $item['guid'],
                number: $item['number'],
                date: Carbon::createFromFormat(DATE_ATOM, $item['date']),
                organization_guid: $item['organization_guid'],
                counterparty_guid: $item['counterparty_guid'],
                title: $item['title'] ?? null,
                closed: $item['closed'] ?? false,
                signed: $item['signed'] ?? false,
                file: $file ? to_hex_string($file) : null,
                expired: $expired ? Carbon::createFromFormat(DATE_ATOM, $expired) : null,
                amount: $item['amount'] ?? null,
            );
            $organizations[] = new Organization(
                guid: $item['organization_guid'],
                name: $item['organization_inn'],
                inn: $item['organization_inn'],
                okved: $item['organization_okved'] ?? null,
                kpp: $item['organization_kpp'] ?? null,
                ogrn: $item['organization_ogrn'] ?? null,
                oktmo: $item['organization_oktmo'] ?? null,
            );
            $counterparties[] = new Counterparty(
                guid: $item['counterparty_guid'],
                name: $item['counterparty_inn'],
                inn: $item['counterparty_inn'],
                okved: $item['counterparty_okved'] ?? null,
                kpp: $item['counterparty_kpp'] ?? null,
                ogrn: $item['counterparty_ogrn'] ?? null,
                oktmo: $item['counterparty_oktmo'] ?? null,
            );
        }

        $this->organizationsBatchDto = new BatchDto(
            items: $organizations,
            checksum: $checksum
        );
        $this->counterpartiesBatchDto = new BatchDto(
            items: $counterparties,
            checksum: $checksum
        );
        $this->contractsBatchDto = new BatchDto(
            items: $contracts,
            checksum: $checksum
        );
    }
}
