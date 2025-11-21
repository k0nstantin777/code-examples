<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Activities;

use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example\Api\DataTransferObjects\StoreEsNsiInvoiceDto;
use App\Services\Example\Api\Exceptions\ApiException;
use App\Services\Example\ApiManager;

final readonly class PushOneInvoice extends PushOneEdbEntity
{
    public function __construct(
        private ApiManager $apiManager,
    ) {}

    /**
     * @param  Invoice  $edbModel
     *
     * @throws ApiException
     */
    protected function pushTo(mixed $edbModel): array
    {
        return $this->apiManager->storeEsNsiInvoice(new StoreEsNsiInvoiceDto(
            guid: $edbModel->guid,
            number: $edbModel->number,
            date: $edbModel->date,
            contractGuid: $edbModel->contract_guid,
            amount: (string) $edbModel->amount,
            currency: $edbModel->currency,
            isPaid: $edbModel->paid ? 1 : 0,
            organizationGuid: $edbModel->organization_guid,
            counterpartyGuid: $edbModel->counterparty_guid,
            organizationInn: $edbModel->organization_inn,
            counterpartyInn: $edbModel->counterparty_inn,
        ));
    }
}
