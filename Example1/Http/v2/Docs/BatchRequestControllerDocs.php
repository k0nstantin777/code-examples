<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v2\Docs;

use OpenApi\Attributes as OA;

/**
 * @api
 */
#[OA\Schema(
    schema: 'EdbBatchRequestStatus',
    properties: [
        new OA\Property(
            property: 'data',
            properties: [
                new OA\Property(
                    property: 'id',
                    description: 'UUID пакетного запроса',
                    type: 'string',
                    format: 'uuid',
                    example: '9da66fc5-b913-410e-86dd-74322c1e7f53'
                ),
                new OA\Property(
                    property: 'status',
                    description: 'Статус обработки пакета',
                    type: 'string',
                    enum: ['pending', 'processing', 'completed', 'failed'],
                    example: 'completed'
                ),
                new OA\Property(
                    property: 'total_records',
                    description: 'Общее количество записей в пакете',
                    type: 'integer',
                    example: 150
                ),
                new OA\Property(
                    property: 'processed_records',
                    description: 'Количество успешно обработанных записей',
                    type: 'integer',
                    example: 147
                ),
                new OA\Property(
                    property: 'failed_records',
                    description: 'Количество записей с ошибками',
                    type: 'integer',
                    example: 3
                ),
                new OA\Property(
                    property: 'errors',
                    description: 'Массив ошибок, возникших при обработке',
                    type: 'array',
                    items: new OA\Items(type: 'string'),
                    example: ['Ошибка обработки записи с GUID 123...'],
                    nullable: true
                ),
                new OA\Property(
                    property: 'started_at',
                    description: 'Дата и время начала обработки (ISO 8601)',
                    type: 'string',
                    format: 'date-time',
                    example: '2025-10-08T10:00:00.000000Z',
                    nullable: true
                ),
                new OA\Property(
                    property: 'completed_at',
                    description: 'Дата и время завершения обработки (ISO 8601)',
                    type: 'string',
                    format: 'date-time',
                    example: '2025-10-08T10:05:23.000000Z',
                    nullable: true
                ),
                new OA\Property(
                    property: 'created_at',
                    description: 'Дата и время создания запроса (ISO 8601)',
                    type: 'string',
                    format: 'date-time',
                    example: '2025-10-08T09:55:00.000000Z'
                ),
            ],
            type: 'object'
        ),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'EdbBatchCreatedResponse',
    properties: [
        new OA\Property(
            property: 'data',
            properties: [
                new OA\Property(
                    property: 'message',
                    type: 'string',
                    example: 'Пакет принят в обработку'
                ),
                new OA\Property(
                    property: 'batch_id',
                    description: 'UUID созданного пакетного запроса',
                    type: 'string',
                    format: 'uuid',
                    example: '9da66fc5-b913-410e-86dd-74322c1e7f53'
                ),
                new OA\Property(
                    property: 'total_records',
                    description: 'Общее количество записей в пакете',
                    type: 'integer',
                    example: 150
                ),
            ],
            type: 'object'
        ),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'EdbBatchValidationResponse',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'string',
            example: 'Успешно'
        ),
    ],
    type: 'object'
)]
final readonly class BatchRequestControllerDocs
{
    #[OA\Get(
        path: '/api/edb/v2/batches/{id}',
        description: 'Получить информацию о статусе обработки пакетного запроса.<br>
            Возвращает детальную информацию включая:<br>
            - Текущий статус (pending, processing, completed, failed)<br>
            - Количество обработанных и неуспешных записей<br>
            - Список ошибок, если они возникли<br>
            - Временные метки начала и завершения обработки',
        summary: 'Получить статус пакетного запроса',
        security: [['edb_bearer' => []]],
        tags: ['Пакетные запросы'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'UUID пакетного запроса',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid'),
                example: '9da66fc5-b913-410e-86dd-74322c1e7f53'
            ),
        ],
    )]
    #[OA\Response(
        response: 200,
        description: 'Информация о пакетном запросе',
        content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchRequestStatus')
    )]
    #[OA\Response(ref: '#/components/responses/401', response: 401)]
    #[OA\Response(ref: '#/components/responses/404', response: 404)]
    #[OA\Response(ref: '#/components/responses/429', response: 429)]
    #[OA\Response(ref: '#/components/responses/500', response: 500)]
    public function show(): void
    {
        // docs
    }
}
