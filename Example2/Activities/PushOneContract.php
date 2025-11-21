<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Activities;

use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example\Api\DataTransferObjects\StoreEsNsiContractDto;
use App\Services\Example\Api\Exceptions\ApiException;
use App\Services\Example\ApiManager;

final readonly class PushOneContract extends PushOneEdbEntity
{
    public function __construct(
        private ApiManager $ApiManager,
    ) {}

    /**
     * @param  Contract  $edbModel
     *
     * @throws ApiException
     */
    protected function pushTo(mixed $edbModel): array
    {
        $attachment = $edbModel->attachments()->first();
        return $this->apiManager->storeEsNsiContract(new StoreEsNsiContractDto(
            guid: $edbModel->guid,
            number: $edbModel->number,
            date: $edbModel->date,
            organizationGuid: $edbModel->organization_guid,
            counterpartyGuid: $edbModel->counterparty_guid,
            isClosed: $edbModel->closed ? 1 : 0,
            isSigned: $edbModel->signed ? 1 : 0,
            expired: $edbModel->expired_at,
            title: $edbModel->title,
            amount: $edbModel->amount,
            file: $attachment ? stream_get_contents($attachment->data) : null,
        ));
    }
}
