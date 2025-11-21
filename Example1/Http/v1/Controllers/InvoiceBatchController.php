<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Controllers;

use App\Services\Example1\Entities\Commands\BatchRequest\CreateCommand;
use App\Services\Example1\Entities\Models\Invoice;
use App\Services\Example1\Http\v1\Requests\StoreBatchInvoiceRequest;
use App\Services\Example1\Jobs\ProcessBatchRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Response;
use Throwable;

class InvoiceBatchController extends Controller
{
    /**
     * @throws Throwable
     */
    public function store(StoreBatchInvoiceRequest $request, CreateCommand $createBatchCommand): JsonResponse
    {
        $dto = $request->getDto();
        $invoicesCount = count($dto->items);

        // Создание записи запроса на импорт
        $batchRequest = $createBatchCommand->execute([
            'entity_type' => Invoice::class,
            'payload' => $dto->items,
            'checksum' => $dto->checksum,
            'total_records' => $invoicesCount,
        ]);

        // Постановка задачи в очередь на обработку
        ProcessBatchRequest::dispatch($batchRequest->id);

        return Response::apiSuccess([
            'message' => 'Пакет принят в обработку',
            'batch_id' => $batchRequest->id,
            'total_records' => $invoicesCount,
        ]);
    }

    /**
     * @throws Throwable
     */
    public function validate(StoreBatchInvoiceRequest $request): JsonResponse
    {
        return Response::apiSuccess('Успешно');
    }
}
