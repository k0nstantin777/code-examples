<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Requests;

use App\Services\Example1\Http\DataTransferObjects\BatchDto;
use App\Services\Example1\Http\DataTransferObjects\Invoice;
use App\Services\Example1\Http\Requests\StoreBatchItemsFormRequest;
use App\Services\Example1\Http\Rules\Boolean;
use App\Services\Example1\Http\Rules\Date;
use App\Services\Example1\Http\Rules\DistinctInCollection;
use App\Services\Example1\Http\Rules\ExistInDb;
use App\Services\Example1\Http\Rules\IsString;
use App\Services\Example1\Http\Rules\Length;
use App\Services\Example1\Http\Rules\MaxLength;
use App\Services\Example1\Http\Rules\Min;
use App\Services\Example1\Http\Rules\Nullable;
use App\Services\Example1\Http\Rules\Numeric;
use App\Services\Example1\Http\Rules\Required;
use App\Services\Example1\Http\Rules\Uuid;
use Illuminate\Support\Carbon;

class StoreBatchInvoiceRequest extends StoreBatchItemsFormRequest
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
            'items' => 'Счета',
        ];
    }

    protected function itemRules(): array
    {
        return [
            'guid' => [new Required, new Uuid],
            'number' => [new Required, new IsString, new MaxLength(255)],
            'date' => [new Required, new Date],
            'paid' => [new Nullable, new Boolean],
            'currency' => [new Required, new IsString, new Length(3)],
            'amount' => [new Required, new Numeric, new Min(0)],
            'contract_guid' => [new Required, new Uuid],
            'organization_guid' => [new Required, new Uuid],
            'counterparty_guid' => [new Required, new Uuid],
        ];
    }

    protected function itemCollectionRules(): array
    {
        return [
            'guid' => [new DistinctInCollection],
            'contract_guid' => [new ExistInDb('edb_contracts', 'guid')],
            'organization_guid' => [new ExistInDb('edb_organizations', 'guid')],
            'counterparty_guid' => [new ExistInDb('edb_counterparties', 'guid')],
        ];
    }

    protected function getItemsAttributes(): array
    {
        return [
            'guid' => 'GUID счета #:position',
            'number' => 'Номер счета #:position',
            'date' => 'Дата счета #:position',
            'currency' => 'Валюта #:position',
            'paid' => 'Статус оплаты #:position',
            'amount' => 'Сумма #:position',
            'contract_guid' => 'GUID договора #:position',
            'organization_guid' => 'GUID организации #:position',
            'counterparty_guid' => 'GUID контрагента #:position',
        ];
    }

    public function getDto(): BatchDto
    {
        $items = array_map(function (array $item) {
            return new Invoice(
                guid: $item['guid'],
                contract_guid: $item['contract_guid'],
                organization_guid: $item['organization_guid'],
                counterparty_guid: $item['counterparty_guid'],
                number: $item['number'],
                date: Carbon::parse($item['date']),
                paid: (bool) ($item['paid'] ?? false),
                currency: $item['currency'],
                amount: (float) $item['amount'],
            );
        }, $this->get('items'));

        return new BatchDto(
            items: $items,
            checksum: $this->get('checksum')
        );
    }
}
