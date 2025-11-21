<?php

declare(strict_types=1);

namespace App\Services\Example1\Services;

use App\Services\Example1\Entities\Commands\BatchRequest\MarkAsCompletedCommand;
use App\Services\Example1\Entities\Commands\BatchRequest\MarkAsFailedCommand;
use App\Services\Example1\Entities\Commands\BatchRequest\MarkAsProcessingCommand;
use App\Services\Example1\Entities\Commands\BatchRequest\UpdateCommand;
use App\Services\Example1\Entities\Models\BatchRequest;
use App\Services\Example1\Services\BatchRequestItemsProcessors\ItemsProcessorFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\LazyCollection;
use Throwable;

final readonly class BatchRequestProcessor
{
    private const int CHUNK_SIZE = 100;

    /**
     * @throws Throwable
     */
    public function storeItems(BatchRequest $batchRequest): void
    {
        try {
            app(MarkAsProcessingCommand::class)->execute($batchRequest->id);

            $lazyCollectionItems = $batchRequest->payload;
            $totalRecords = $lazyCollectionItems->count();

            Log::channel('enterprise-data-bus')->info('Starting processing batch request', [
                'batch_request_id' => $batchRequest->id,
                'total_records' => $totalRecords,
            ]);

            foreach ($lazyCollectionItems->chunk(self::CHUNK_SIZE) as $chunk) {
                $this->processChunk($batchRequest->refresh(), $chunk);
            }

            $batchRequest = $batchRequest->refresh();
            if ($batchRequest->failed_records > 0) {
                $this->markAsFiled($batchRequest, 'Не все сущности обработаны');
            } else {
                $this->markAsCompleted($batchRequest);
            }
        } catch (Throwable $e) {
            $this->markAsFiled($batchRequest->refresh(), $e->getMessage());

            throw $e;
        }
    }

    /**
     * @throws Throwable
     */
    private function markAsCompleted(BatchRequest $batchRequest): void
    {
        app(MarkAsCompletedCommand::class)->execute($batchRequest->id);

        Log::channel('enterprise-data-bus')->info('Batch request processing completed', [
            'batch_request_id' => $batchRequest->id,
            'processed_records' => $batchRequest->processed_records,
            'failed_records' => $batchRequest->failed_records,
        ]);
    }

    /**
     * @throws Throwable
     */
    private function markAsFiled(BatchRequest $batchRequest, string $error): void
    {
        app(MarkAsFailedCommand::class)->execute(
            $batchRequest->id,
            array_merge(($batchRequest->errors ?? []), [$error])
        );

        Log::channel('enterprise-data-bus')->error('Batch request processing failed', [
            'batch_request_id' => $batchRequest->id,
            'exception' => $error,
        ]);
    }

    /**
     * @throws Throwable
     */
    private function processChunk(BatchRequest $batchRequest, LazyCollection $chunkItems): void
    {
        $itemsProcessor = app(ItemsProcessorFactory::class)->getProcessor($batchRequest->entity_type);
        $updateBatchRequestCommand = app(UpdateCommand::class);
        try {
            \transaction(function () use ($itemsProcessor, $chunkItems, $batchRequest, $updateBatchRequestCommand) {
                $itemsProcessor->process($chunkItems);

                $updateBatchRequestCommand->execute($batchRequest->id, [
                    'processed_records' => $batchRequest->processed_records + count($chunkItems),
                ]);
            });
        } catch (Throwable $e) {
            $updateBatchRequestCommand->execute($batchRequest->id, [
                'failed_records' => $batchRequest->failed_records + count($chunkItems),
                'errors' => array_merge(($batchRequest->errors ?? []), [$e->getMessage()]),
            ]);
        }
    }
}
