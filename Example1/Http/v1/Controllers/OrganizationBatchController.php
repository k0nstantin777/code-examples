<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Controllers;

use App\Services\Example1\Entities\Commands\BatchRequest\CreateCommand;
use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Http\v1\Requests\StoreBatchOrganizationRequest;
use App\Services\Example1\Jobs\ProcessBatchRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Response;
use Throwable;

class OrganizationBatchController extends Controller
{
    /**
     * Store multiple organizations.
     *
     * @throws Throwable
     */
    public function store(StoreBatchOrganizationRequest $request, CreateCommand $createBatchCommand): JsonResponse
    {
        $dto = $request->getDto();
        $organizationsCount = count($dto->items);

        // Создание записи запроса на импорт
        $batchRequest = $createBatchCommand->execute([
            'entity_type' => Organization::class,
            'payload' => $dto->items,
            'checksum' => $dto->checksum,
            'total_records' => $organizationsCount,
        ]);

        // Постановка задачи в очередь на обработку
        ProcessBatchRequest::dispatch($batchRequest->id);

        return Response::apiSuccess([
            'message' => 'Пакет принят в обработку',
            'batch_id' => $batchRequest->id,
            'total_records' => $organizationsCount,
        ]);
    }

    /**
     * Validate multiple organizations.
     * @throws Throwable
     */
    public function validate(StoreBatchOrganizationRequest $request): JsonResponse
    {
        return Response::apiSuccess('Успешно');
    }
}
