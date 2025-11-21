<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Docs;

use OpenApi\Attributes as OA;

/**
 * @api
 */
#[OA\Schema(
    schema: 'EdbInvoiceItem',
    required: ['guid', 'contract_guid', 'organization_guid', 'counterparty_guid', 'number', 'date', 'currency', 'amount'],
    properties: [
        new OA\Property(
            property: 'guid',
            description: 'Уникальный идентификатор счета (UUID)',
            type: 'string',
            format: 'uuid',
            example: '550e8400-e29b-41d4-a716-446655440000'
        ),
        new OA\Property(
            property: 'contract_guid',
            description: 'GUID договора (UUID)',
            type: 'string',
            format: 'uuid',
            example: '650e8400-e29b-41d4-a716-446655440001'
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
            description: 'Номер счета',
            type: 'string',
            example: 'СЧ-12345/2024'
        ),
        new OA\Property(
            property: 'date',
            description: 'Дата счета',
            type: 'string',
            format: 'date',
            example: '2024-10-14'
        ),
        new OA\Property(
            property: 'paid',
            description: 'Статус оплаты счета',
            type: 'boolean',
            example: false
        ),
        new OA\Property(
            property: 'currency',
            description: 'Валюта счета (ISO 4217, 3 символа)',
            type: 'string',
            example: 'RUB'
        ),
        new OA\Property(
            property: 'amount',
            description: 'Сумма счета',
            type: 'number',
            format: 'float',
            example: 150000.50
        ),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'EdbBatchInvoiceRequest',
    required: ['items'],
    properties: [
        new OA\Property(
            property: 'items',
            description: 'Массив счетов для загрузки (от 1 до 5000 элементов)',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/EdbInvoiceItem'),
            maxItems: 5000,
            minItems: 1
        ),
    ],
    type: 'object'
)]
final readonly class InvoiceBatchControllerDocs
{
    #[OA\Post(
        path: '/api/edb/v1/invoices/batch/store',
        description: 'Принимает пакет данных со счетами для асинхронной обработки.<br>
            Пакет может содержать от 1 до 5000 счетов.<br>
            После принятия пакет обрабатывается асинхронно в очереди.<br>
            Статус обработки можно отслеживать через эндпоинт GET /api/edb/v1/batches/{batch_id}',
        summary: 'Создание пакетной загрузки счетов',
        security: [['edb_bearer' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchInvoiceRequest')
        ),
        tags: ['Счета'],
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
        path: '/api/edb/v1/invoices/batch/validate',
        description: 'Проверяет корректность данных пакета счетов без сохранения в базу данных.<br>
            Можно использовать для предварительной проверки данных перед отправкой на загрузку.<br>
            Валидируются все поля согласно правилам: форматы валюты, суммы, связи с договорами и т.д.',
        summary: 'Валидация пакета счетов',
        security: [['edb_bearer' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchInvoiceRequest')
        ),
        tags: ['Счета'],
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
