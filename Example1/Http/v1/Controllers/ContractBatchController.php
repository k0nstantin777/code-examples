<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Controllers;

use App\Services\Example1\Entities\Commands\BatchRequest\CreateCommand;
use App\Services\Example1\Entities\Models\Contract;
use App\Services\Example1\Http\v1\Requests\StoreBatchContractRequest;
use App\Services\Example1\Jobs\ProcessBatchRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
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
        $dto = $request->getDto();
        $contractsCount = count($dto->items);

        // Создание записи запроса на импорт
        $batchRequest = $createBatchCommand->execute([
            'entity_type' => Contract::class,
            'payload' => $dto->items,
            'checksum' => $dto->checksum,
            'total_records' => $contractsCount,
        ]);

        // Постановка задачи в очередь на обработку
        ProcessBatchRequest::dispatch($batchRequest->id);

        return Response::apiSuccess([
            'message' => 'Пакет принят в обработку',
            'batch_id' => $batchRequest->id,
            'total_records' => $contractsCount,
        ]);
    }

    /**
     * Validate multiple contracts.
     * @throws Throwable
     */
    public function validate(StoreBatchContractRequest $request): JsonResponse
    {
        return Response::apiSuccess('Успешно');
    }
}
