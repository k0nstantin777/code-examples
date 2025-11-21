<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Requests;

use App\Services\Example1\Http\DataTransferObjects\BatchDto;
use App\Services\Example1\Http\DataTransferObjects\Contract;
use App\Services\Example1\Http\Requests\StoreBatchItemsFormRequest;
use App\Services\Example1\Http\Rules\BinaryFile;
use App\Services\Example1\Http\Rules\BinaryFileMaxSize;
use App\Services\Example1\Http\Rules\BinaryFileMimeTypes;
use App\Services\Example1\Http\Rules\Boolean;
use App\Services\Example1\Http\Rules\Date;
use App\Services\Example1\Http\Rules\DistinctInCollection;
use App\Services\Example1\Http\Rules\ExistInDb;
use App\Services\Example1\Http\Rules\IsString;
use App\Services\Example1\Http\Rules\MaxLength;
use App\Services\Example1\Http\Rules\Min;
use App\Services\Example1\Http\Rules\Nullable;
use App\Services\Example1\Http\Rules\Numeric;
use App\Services\Example1\Http\Rules\Required;
use App\Services\Example1\Http\Rules\Uuid;
use DateTimeInterface;
use Illuminate\Support\Carbon;

class StoreBatchContractRequest extends StoreBatchItemsFormRequest
{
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

    protected function itemRules(): array
    {
        return [
            'guid' => [new Required, new Uuid],
            'mdm_key' => [new Nullable, new Uuid],
            'number' => [new Required, new IsString, new MaxLength(255)],
            'date' => [new Required, new Date(DateTimeInterface::ATOM)],
            'title' => [new Nullable, new IsString, new MaxLength(255)],
            'organization_guid' => [new Required, new Uuid],
            'counterparty_guid' => [new Required, new Uuid],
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
            'expired' => [new Nullable, new Date(DateTimeInterface::ATOM)],
            'amount' => [new Nullable, new Numeric, new Min(0)],
        ];
    }

    protected function itemCollectionRules(): array
    {
        return [
            'guid' => [new DistinctInCollection],
            'mdm_key' => [new DistinctInCollection],
            'organization_guid' => [new ExistInDb('edb_organizations', 'guid')],
            'counterparty_guid' => [new ExistInDb('edb_counterparties', 'guid')],
        ];
    }

    protected function getItemsAttributes(): array
    {
        return [
            'guid' => 'GUID договора #:position',
            'mdm_key' => 'MDM key договора #:position',
            'number' => 'Номер договора #:position',
            'date' => 'Дата договора #:position',
            'title' => 'Наименование договора #:position',
            'organization_guid' => 'GUID организации #:position',
            'counterparty_guid' => 'GUID контрагента #:position',
            'closed' => 'Статус закрытия договора #:position',
            'signed' => 'Статус подписания договора #:position',
            'file' => 'Файл договора #:position',
            'expired' => 'Срок действия договора #:position',
            'amount' => 'Сумма договора #:position',
        ];
    }

    public function getDto(): BatchDto
    {
        $items = [];
        foreach ($this->getItems() as $item) {
            $expired = $item['expired'] ?? null;
            $file = $item['file'] ?? null;
            $items[] = new Contract(
                guid: $item['guid'],
                number: $item['number'],
                date: Carbon::parse($item['date']),
                organization_guid: $item['organization_guid'],
                counterparty_guid: $item['counterparty_guid'],
                title: $item['title'] ?? null,
                closed: $item['closed'] ?? false,
                signed: $item['signed'] ?? false,
                file: $file ? to_hex_string($file) : null,
                expired: $expired ? Carbon::parse($expired) : null,
                amount: $item['amount'] ?? null,
                mdm_key: $item['mdm_key'] ?? null,
            );
        }

        return new BatchDto(
            items: $items,
            checksum: $this->get('checksum')
        );
    }
}
