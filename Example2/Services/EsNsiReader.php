<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Services;

use App\Integrations\EsNsi\Enums\SyncStatus;
use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Models\Employee;
use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Entities\Models\Person;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;

final readonly class EsNsiReader
{
    /**
     * @template EdbModel of Organization|Counterparty|Contract|Employee|Invoice|Person
     *
     * @psalm-param EdbModel $edbModel
     *
     * @return Collection<int, EdbModel>
     */
    public function getNotSyncedEntities(
        Organization|Counterparty|Contract|Employee|Invoice|Person $edbModel,
        int $limit = 50,
        int $offset = 0
    ): Collection {
        $edbModelTable = $edbModel->getTable();

        return $edbModel->newQuery()
            ->select($edbModelTable.'.*')
            ->leftJoin(
                'sync_edb_entity_events',
                fn (JoinClause $join) => $join
                    ->on($edbModelTable.'.guid', '=', 'sync_edb_entity_events.edb_entity_guid')
                    ->where('sync_edb_entity_events.edb_entity_type', get_class($edbModel))

            )
            ->whereNull('sync_edb_entity_events.id')
            ->orWhereIn('sync_edb_entity_events.status', [
                SyncStatus::PROCESSING->value,
                SyncStatus::FAILED->value,
                SyncStatus::NEED_RESEND->value,
            ])
            ->orderBy($edbModelTable.'.created_at')
            ->limit($limit)
            ->offset($offset)
            ->get();
    }
}
