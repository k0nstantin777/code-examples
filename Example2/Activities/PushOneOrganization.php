<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Activities;

use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example\Api\DataTransferObjects\StoreEsNsiOrganizationDto;
use App\Services\Example\Api\Exceptions\ApiException;
use App\Services\Example\ApiManager;

final readonly class PushOneOrganization extends PushOneEdbEntity
{
    public function __construct(
        private ApiManager $apiManager,
    ) {}

    /**
     * @param  Organization  $edbModel
     *
     * @throws ApiException
     */
    protected function pushTo(mixed $edbModel): array
    {
        return $this->apiManager->storeEsNsiOrganization(new StoreEsNsiOrganizationDto(
            guid: $edbModel->guid,
            name: $edbModel->name,
            inn: $edbModel->inn,
            okved: $edbModel->okved,
            kpp: $edbModel->kpp,
            ogrn: $edbModel->ogrn,
            oktmo: $edbModel->oktmo,
        ));
    }
}
