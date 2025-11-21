<?php

namespace App\Integrations\EsNsi\Jobs;

use App\Integrations\EsNsi\Activities\PushOneContract;
use App\Integrations\EsNsi\Activities\PushOneCounterparty;
use App\Integrations\EsNsi\Activities\PushOneEdbEntity;
use App\Integrations\EsNsi\Activities\PushOneEmployee;
use App\Integrations\EsNsi\Activities\PushOneInvoice;
use App\Integrations\EsNsi\Activities\PushOneOrganization;
use App\Integrations\EsNsi\Activities\PushOnePerson;
use App\Integrations\EsNsi\Services\EsNsiReader;
use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Models\Employee;
use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Entities\Models\Person;
use App\Services\Queue\QueueName;
use App\Services\Queue\RunAsync;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class PushNotSyncedJob implements ShouldQueue
{
    use Queueable;

    private int $jobIndex = 0;

    public function __construct(
        private readonly EsNsiReader $esNsiReader,
    ) {
        $this->onQueue(QueueName::INTEGRATION_ESNSI);
    }

    /**
     * Execute the job.
     *
     * @throws Throwable
     */
    public function handle(): void
    {
        $this->syncEntities(app(PushOneOrganization::class), new Organization);
        $this->syncEntities(app(PushOneCounterparty::class), new Counterparty);
        $this->syncEntities(app(PushOneContract::class), new Contract);
        $this->syncEntities(app(PushOneInvoice::class), new Invoice);
        $this->syncEntities(app(PushOneEmployee::class), new Employee);
        $this->syncEntities(app(PushOnePerson::class), new Person);
    }

    private function syncEntities(PushOneEdbEntity $activity, Organization|Counterparty|Contract|Employee|Invoice|Person $edbModel): void
    {
        $limit = 50;
        $offset = 0;

        do {
            $entities = $this->esNsiReader->getNotSyncedEntities($edbModel, $limit, $offset);

            foreach ($entities as $entity) {
                RunAsync::dispatch(
                    [$activity, 'push'],
                    [$entity],
                    get_class($edbModel).':'.$entity->guid
                )
                    ->delay($this->jobIndex)
                    ->onQueue(QueueName::INTEGRATION_ESNSI);
                $this->jobIndex++;
            }

            $offset += $limit;
        } while (count($entities) === $limit);
    }
}
