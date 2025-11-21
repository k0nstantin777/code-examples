<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v2\Requests;

use App\Services\Example1\Entities\Queries\CounterpartyFetcher;
use App\Services\Example1\Entities\Queries\OrganizationFetcher;
use App\Services\Example1\Http\DataTransferObjects\BatchDto;
use App\Services\Example1\Http\DataTransferObjects\Invoice;
use App\Services\Example1\Http\Requests\StoreBatchItemsFormRequest;
use App\Services\Example1\Http\Rules\Boolean;
use App\Services\Example1\Http\Rules\Date;
use App\Services\Example1\Http\Rules\DistinctInCollection;
use App\Services\Example1\Http\Rules\IsString;
use App\Services\Example1\Http\Rules\Length;
use App\Services\Example1\Http\Rules\MaxLength;
use App\Services\Example1\Http\Rules\Min;
use App\Services\Example1\Http\Rules\Nullable;
use App\Services\Example1\Http\Rules\Numeric;
use App\Services\Example1\Http\Rules\RegExp;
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
            'date' => [new Required, new Date(DATE_ATOM)],
            'paid' => [new Nullable, new Boolean],
            'currency' => [new Required, new IsString, new Length(3)],
            'amount' => [new Required, new Numeric, new Min(0)],
            'contract_guid' => [new Required, new Uuid],
            'organization_inn' => [new Required, new IsString, new RegExp('/^\d{10}$|^\d{12}$/')],
            'counterparty_inn' => [new Required, new IsString, new RegExp('/^\d{10}$|^\d{12}$/')],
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
            'guid' => 'GUID счета #:position',
            'number' => 'Номер счета #:position',
            'date' => 'Дата счета #:position',
            'currency' => 'Валюта #:position',
            'paid' => 'Статус оплаты #:position',
            'amount' => 'Сумма #:position',
            'contract_guid' => 'GUID договора #:position',
            'organization_inn' => 'ИНН организации #:position',
            'counterparty_inn' => 'ИНН контрагента #:position',
        ];
    }

    public function getDto(): BatchDto
    {
        $items = [];
        $identifiers = $this->getIdentifiers();
        foreach ($this->getItems() as $item) {
            $items[] = new Invoice(
                guid: $item['guid'],
                contract_guid: $item['contract_guid'],
                number: $item['number'],
                date: Carbon::createFromFormat(DATE_ATOM, $item['date']),
                paid: (bool) ($item['paid'] ?? false),
                currency: $item['currency'],
                amount: (float) $item['amount'],
                organization_guid: $identifiers['organizations'][$item['organization_inn']] ?? null,
                counterparty_guid: $identifiers['counterparties'][$item['counterparty_inn']] ?? null,
                organization_inn: $item['organization_inn'] ?? null,
                counterparty_inn: $item['counterparty_inn'] ?? null,
            );
        }

        return new BatchDto(
            items: $items,
            checksum: $this->get('checksum')
        );
    }

    /**
     * @return array{
     *     organizations: array<string,string>,
     *     counterparties: array<string,string>
     * }
     */
    private function getIdentifiers(): array
    {
        $organizationInns = [];
        $counterpartyInns = [];
        foreach ($this->getItems() as $item) {
            $organizationInn = $item['organization_inn'];
            $counterpartyInn = $item['counterparty_inn'];

            if (! isset($organizationInns[$organizationInn])) {
                $organizationInns[$organizationInn] = $organizationInn;
            }
            if (! isset($organizations[$organizationInn])) {
                $counterpartyInns[$counterpartyInn] = $counterpartyInn;
            }
        }

        $organizations = app(OrganizationFetcher::class)->search([
            'inn' => $organizationInns,
        ])->pluck('guid', 'inn')->all();
        $counterparties = app(CounterpartyFetcher::class)->search([
            'inn' => $counterpartyInns,
        ])->pluck('guid', 'inn')->all();

        return [
            'organizations' => $organizations,
            'counterparties' => $counterparties,
        ];
    }
}
