<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Docs;

use OpenApi\Attributes as OA;

/**
 * @api
 */
#[OA\Schema(
    schema: 'EdbContractItem',
    required: ['guid', 'organization_guid', 'counterparty_guid', 'number', 'date'],
    properties: [
        new OA\Property(
            property: 'guid',
            description: 'Уникальный идентификатор Контракта (UUID)',
            type: 'string',
            format: 'uuid',
            example: '550e8400-e29b-41d4-a716-446655440000'
        ),
        new OA\Property(
            property: 'organization_guid',
            description: 'GUID организации (UUID)',
            type: 'string',
            format: 'uuid',
            example: '750e8400-e29b-41d4-a716-446655440002'
        ),
        new OA\Property(
            property: 'counterparty_guid',
            description: 'GUID контрагента (UUID)',
            type: 'string',
            format: 'uuid',
            example: '850e8400-e29b-41d4-a716-446655440003'
        ),
        new OA\Property(
            property: 'number',
            description: 'Номер Контракта (до 255 знаков)',
            type: 'string',
            maxLength: 255,
            example: 'СЧ-12345/2024'
        ),
        new OA\Property(
            property: 'date',
            description: 'Дата Контракта',
            type: 'string',
            format: 'date',
            example: '2024-10-14'
        ),
        new OA\Property(
            property: 'title',
            description: 'Заголовок контракта (до 255 знаков)',
            type: 'string',
            maxLength: 255,
            example: 'RUB',
            nullable: true
        ),
        new OA\Property(
            property: 'mdm_key',
            description: 'MDM ключ контракта (UUID)',
            type: 'string',
            format: 'uuid',
            example: '650e8400-e29b-41d4-a716-446655440001',
            nullable: true
        ),
        new OA\Property(
            property: 'closed',
            description: 'Статус закрытия договора',
            type: 'boolean',
            example: false,
            nullable: true
        ),
        new OA\Property(
            property: 'signed',
            description: 'Статус подписания договора',
            type: 'boolean',
            example: true,
            nullable: true
        ),
        new OA\Property(
            property: 'file',
            description: 'Файл договора в формате бинарном или hex формате (макс. 10 МБ, PDF, JPEG, GIF, PNG, TIFF)',
            type: 'string',
            format: 'byte',
            example: '89504E470D0A1A0A0000000D4948445200000200000002000806000000F478D4FA0000000...',
            nullable: true
        ),
        new OA\Property(
            property: 'expired',
            description: 'Срок действия договора (ISO 8601)',
            type: 'string',
            format: 'date-time',
            example: '2025-12-31T23:59:59+00:00',
            nullable: true
        ),
        new OA\Property(
            property: 'amount',
            description: 'Сумма договора',
            type: 'number',
            format: 'float',
            example: 1000000.50,
            nullable: true
        ),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'EdbBatchContractRequest',
    required: ['items'],
    properties: [
        new OA\Property(
            property: 'items',
            description: 'Массив контрактов для загрузки (от 1 до 1000 элементов)',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/EdbContractItem'),
            maxItems: 1000,
            minItems: 1
        ),
    ],
    type: 'object'
)]
final readonly class ContractBatchControllerDocs
{
    #[OA\Post(
        path: '/api/edb/v1/contracts/batch/store',
        description: 'Принимает пакет данных c контрактами для асинхронной обработки.<br>
            Пакет может содержать от 1 до 1000 контрактов.<br>
            После принятия пакет обрабатывается асинхронно в очереди.<br>
            Статус обработки можно отслеживать через эндпоинт GET /api/edb/v1/batches/{batch_id}',
        summary: 'Создание пакетной загрузки контрактов',
        security: [['edb_bearer' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchContractRequest')
        ),
        tags: ['Контракты'],
    )]
    #[OA\Response(
        response: 200,
        description: 'Пакет успешно принят в обработку',
        content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchCreatedResponse')
    )]
    #[OA\Response(
        response: 400,
        description: 'Данный пакет уже обработан или находится в очереди на обработку',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', type: 'string', example: 'Данный пакет уже обработан или находится в очереди на обработку'),
        ])
    )]
    #[OA\Response(ref: '#/components/responses/401', response: 401)]
    #[OA\Response(ref: '#/components/responses/422', response: 422)]
    #[OA\Response(ref: '#/components/responses/429', response: 429)]
    #[OA\Response(ref: '#/components/responses/500', response: 500)]
    public function store(): void
    {
        // docs
    }

    #[OA\Post(
        path: '/api/edb/v1/contracts/batch/validate',
        description: 'Проверяет корректность данных пакета контрактов без сохранения в базу данных.<br>
            Можно использовать для предварительной проверки данных перед отправкой на загрузку.<br>
            Валидируются все поля согласно правилам: форматы номер, дата, связи с организациями и т.д.',
        summary: 'Валидация пакета контрактов',
        security: [['edb_bearer' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchContractRequest')
        ),
        tags: ['Контракты'],
    )]
    #[OA\Response(
        response: 200,
        description: 'Данные валидны',
        content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchValidationResponse')
    )]
    #[OA\Response(
        response: 400,
        description: 'Данный пакет уже обработан или находится в очереди на обработку',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', type: 'string', example: 'Данный пакет уже обработан или находится в очереди на обработку'),
        ])
    )]
    #[OA\Response(ref: '#/components/responses/401', response: 401)]
    #[OA\Response(ref: '#/components/responses/422', response: 422)]
    #[OA\Response(ref: '#/components/responses/429', response: 429)]
    #[OA\Response(ref: '#/components/responses/500', response: 500)]
    public function validate(): void
    {
        // docs
    }
}
