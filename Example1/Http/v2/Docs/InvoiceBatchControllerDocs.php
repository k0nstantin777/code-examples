<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v2\Docs;

use OpenApi\Attributes as OA;

/**
 * @api
 */
#[OA\Schema(
    schema: 'EdbInvoiceItem',
    required: ['guid', 'contract_guid', 'organization_inn', 'counterparty_inn', 'number', 'date', 'currency', 'amount'],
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
            property: 'organization_inn',
            description: 'ИНН организации (10 или 12 цифр)',
            type: 'string',
            pattern: '^\d{10}$|^\d{12}$',
            example: '7704366364'
        ),
        new OA\Property(
            property: 'counterparty_inn',
            description: 'ИНН контрагента (10 или 12 цифр)',
            type: 'string',
            pattern: '^\d{10}$|^\d{12}$',
            example: '7707083893'
        ),
        new OA\Property(
            property: 'number',
            description: 'Номер счета (до 255 знаков)',
            type: 'string',
            maxLength: 255,
            example: 'СЧ-12345/2024'
        ),
        new OA\Property(
            property: 'date',
            description: 'Дата счета (ISO 8601)',
            type: 'string',
            format: 'date-time',
            example: '2024-10-14T00:00:00+00:00'
        ),
        new OA\Property(
            property: 'paid',
            description: 'Статус оплаты счета',
            type: 'boolean',
            example: false,
            nullable: true
        ),
        new OA\Property(
            property: 'currency',
            description: 'Валюта счета (ISO 4217, 3 символа)',
            type: 'string',
            minLength: 3,
            maxLength: 3,
            example: 'RUB'
        ),
        new OA\Property(
            property: 'amount',
            description: 'Сумма счета (не меньше 0)',
            type: 'number',
            format: 'float',
            minimum: 0,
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
        path: '/api/edb/v2/invoices/batch/store',
        description: 'Принимает пакет данных со счетами для асинхронной обработки.<br>
            Пакет может содержать от 1 до 5000 счетов.<br>
            После принятия пакет обрабатывается асинхронно в очереди.<br>
            Статус обработки можно отслеживать через эндпоинт GET /api/edb/v2/batches/{batch_id}',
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
