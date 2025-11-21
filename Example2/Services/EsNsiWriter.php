<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Services;

use App\Integrations\EsNsi\Enums\SyncStatus;
use App\Integrations\EsNsi\Models\SyncEdbEntityEvent;
use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Models\Employee;
use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Entities\Models\Person;

final readonly class EsNsiWriter
{
    public function markAsNeedResend(Organization|Counterparty|Contract|Employee|Invoice|Person $edbModel): void
    {
        SyncEdbEntityEvent::where([
            ['edb_entity_guid', $edbModel->guid],
            ['edb_entity_type', get_class($edbModel)],
        ])->update([
            'status' => SyncStatus::NEED_RESEND,
        ]);
    }
}
