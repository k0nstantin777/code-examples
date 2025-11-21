<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Activities;

use App\Integrations\EsNsi\Enums\SyncStatus;
use App\Integrations\EsNsi\Models\SyncEdbEntityEvent;
use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Models\Employee;
use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Entities\Models\Person;
use App\Services\Example\Api\Exceptions\ApiException;
use Throwable;

abstract readonly class PushOneEdbEntity
{
    /**
     * @throws Throwable
     */
    public function push(Organization|Counterparty|Contract|Employee|Invoice|Person $edbModel): void
    {
        $syncEvent = SyncEdbEntityEvent::where([
            ['edb_entity_guid', $edbModel->guid],
            ['edb_entity_type', get_class($edbModel)],
        ])->first();

        if ($syncEvent && $syncEvent->status === SyncStatus::COMPLETED) {
            return;
        }

        $syncEvent = \transaction(function () use ($edbModel) {
            return SyncEdbEntityEvent::updateOrCreate([
                'edb_entity_guid' => $edbModel->guid,
                'edb_entity_type' => get_class($edbModel),
            ], [
                'status' => SyncStatus::PROCESSING,
            ]);
        });

        try {
            $response = $this->pushTo($edbModel);

            \transaction(function () use ($response, $syncEvent) {
                return $syncEvent->update([
                    'response' => $response,
                    'status' => SyncStatus::COMPLETED,
                    'last_requested_at' => now(),
                ]);
            });
        } catch (Throwable $e) {
            \transaction(function () use ($e, $syncEvent) {
                return $syncEvent->update([
                    'response' => $e->getMessage(),
                    'status' => SyncStatus::FAILED,
                    'last_requested_at' => now(),
                ]);
            });
        }
    }

    /**
     * @param  Organization|Counterparty|Contract|Employee|Invoice|Person  $edbModel
     *
     * @throws ApiException
     */
    abstract protected function pushTo(mixed $edbModel): array;
}
