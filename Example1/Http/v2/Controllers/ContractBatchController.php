<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v2\Controllers;

use App\Services\Example1\Entities\Commands\BatchRequest\CreateCommand;
use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Entities\Models\Counterparty;
use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Http\v2\Requests\StoreBatchContractRequest;
use App\Services\Example1\Jobs\ProcessBatchRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Response;
use Throwable;

class ContractBatchController extends Controller
{
    /**
     * Store multiple contracts.
     *
     * @throws Throwable
     */
    public function store(StoreBatchContractRequest $request, CreateCommand $createBatchCommand): JsonResponse
    {
        $contractsBatchRequest = \transaction(function () use ($request, $createBatchCommand) {
            $contractsBatchDto = $request->getContractsBatchDto();
            $contractsCount = count($contractsBatchDto->items);

            $contractsBatchRequest = $createBatchCommand->execute([
                'entity_type' => Contract::class,
                'payload' => $contractsBatchDto->items,
                'checksum' => $contractsBatchDto->checksum,
                'total_records' => $contractsCount,
            ]);

            $organizationsBatchDto = $request->getOrganizationsBatchDto();

            $organizationBatchRequest = $createBatchCommand->execute([
                'entity_type' => Organization::class,
                'payload' => $organizationsBatchDto->items,
                'checksum' => $organizationsBatchDto->checksum,
                'total_records' => count($organizationsBatchDto->items),
            ]);

            $counterpartiesBatchDto = $request->getCounterpartiesBatchDto();

            $counterpartiesBatchRequest = $createBatchCommand->execute([
                'entity_type' => Counterparty::class,
                'payload' => $counterpartiesBatchDto->items,
                'checksum' => $counterpartiesBatchDto->checksum,
                'total_records' => count($counterpartiesBatchDto->items),
            ]);

            Bus::batch([
                new ProcessBatchRequest($organizationBatchRequest->id),
                new ProcessBatchRequest($counterpartiesBatchRequest->id),
                new ProcessBatchRequest($contractsBatchRequest->id),
            ])->dispatch();

            return $contractsBatchRequest;
        });

        return Response::apiSuccess([
            'message' => 'Пакет принят в обработку',
            'batch_id' => $contractsBatchRequest->id,
            'total_records' => $contractsBatchRequest->total_records,
        ]);
    }

    /**
     * Validate multiple contracts.
     *
     * @throws Throwable
     */
    public function validate(StoreBatchContractRequest $request): JsonResponse
    {
        return Response::apiSuccess('Успешно');
    }
}
