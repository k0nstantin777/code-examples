<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\Contract;

use App\Services\Example1\Entities\Commands\Attachment\UpsertCommand as AttachmentUpsertCommand;
use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Repositories\ContractRepository;
use App\Services\Example1\Events\ContractCreated;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Carbon;
use Throwable;

final readonly class CreateCommand
{
    public function __construct(
        private ContractRepository $repository,
        private AttachmentUpsertCommand $attachmentUpsertCommand,
        private Dispatcher $dispatcher,
    ) {}

    /**
     * @param array{
     *     guid: string,
     *     number: string,
     *     date: string,
     *     title?: string|null,
     *     organization_guid: string,
     *     counterparty_guid: string,
     *     mdm_key?: string|null,
     *     closed?: bool|null,
     *     signed?: bool|null,
     *     file?: string|null,
     *     expired?: Carbon|string|null,
     *     amount?: float|null,
     * } $data
     *
     * @throws Throwable
     */
    public function execute(array $data): Contract
    {
        $model = \transaction(function () use ($data) {
            $model = $this->repository->create([
                'guid' => $data['guid'],
                'number' => $data['number'],
                'date' => $data['date'],
                'title' => $data['title'] ?? null,
                'organization_guid' => $data['organization_guid'],
                'counterparty_guid' => $data['counterparty_guid'],
                'mdm_key' => $data['mdm_key'] ?? null,
                'closed' => $data['closed'] ?? false,
                'signed' => $data['signed'] ?? false,
                'expired_at' => $data['expired'] ?? null,
                'amount' => $data['amount'] ?? null,
            ]);

            if (filled($data['file'])) {
                $this->attachmentUpsertCommand->execute([
                    'attachmentable_guid' => $model->guid,
                    'attachmentable_type' => Contract::class,
                    'data' => (string) $data['file'],
                ]);
            }

            return $model;
        });

        $this->dispatcher->dispatch(new ContractCreated($model));

        return $model;
    }
}
