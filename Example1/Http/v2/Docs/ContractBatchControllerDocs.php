<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v2\Docs;

use OpenApi\Attributes as OA;

/**
 * @api
 */
#[OA\Schema(
    schema: 'EdbContractItem',
    required: [
        'guid',
        'number',
        'date',
        'organization_guid',
        'organization_inn',
        'counterparty_guid',
        'counterparty_inn',
    ],
    properties: [
        new OA\Property(
            property: 'guid',
            description: 'Уникальный идентификатор Контракта (UUID)',
            type: 'string',
            format: 'uuid',
            example: '550e8400-e29b-41d4-a716-446655440000'
        ),
        new OA\Property(
            property: 'number',
            description: 'Номер Контракта (до 255 знаков)',
            type: 'string',
            maxLength: 255,
            example: 'ДГ-12345/2024'
        ),
        new OA\Property(
            property: 'date',
            description: 'Дата Контракта (ISO 8601)',
            type: 'string',
            format: 'date-time',
            example: '2024-10-14T00:00:00+00:00'
        ),
        new OA\Property(
            property: 'title',
            description: 'Заголовок контракта (до 255 знаков)',
            type: 'string',
            maxLength: 255,
            example: 'Договор на поставку товаров',
            nullable: true
        ),
        new OA\Property(
            property: 'organization_guid',
            description: 'GUID организации (UUID)',
            type: 'string',
            format: 'uuid',
            example: '750e8400-e29b-41d4-a716-446655440002'
        ),
        new OA\Property(
            property: 'organization_inn',
            description: 'ИНН организации (10 или 12 цифр)',
            type: 'string',
            pattern: '^\d{10}$|^\d{12}$',
            example: '7704366364'
        ),
        new OA\Property(
            property: 'organization_okved',
            description: 'ОКВЭД организации',
            type: 'string',
            pattern: '^\d{2}(\.\d{1,2}){0,2}$',
            example: '62.01',
            nullable: true
        ),
        new OA\Property(
            property: 'organization_oktmo',
            description: 'ОКТМО организации (8 или 11 цифр)',
            type: 'string',
            pattern: '^\d{8}$|^\d{11}$',
            example: '45382000',
            nullable: true
        ),
        new OA\Property(
            property: 'organization_kpp',
            description: 'КПП организации (9 цифр)',
            type: 'string',
            pattern: '^\d{9}$',
            example: '770401001',
            nullable: true
        ),
        new OA\Property(
            property: 'organization_ogrn',
            description: 'ОГРН организации (13 или 15 цифр)',
            type: 'string',
            pattern: '^\d{13}$|^\d{15}$',
            example: '1027700132195',
            nullable: true
        ),
        new OA\Property(
            property: 'counterparty_guid',
            description: 'GUID контрагента (UUID)',
            type: 'string',
            format: 'uuid',
            example: '850e8400-e29b-41d4-a716-446655440003'
        ),
        new OA\Property(
            property: 'counterparty_inn',
            description: 'ИНН контрагента (10 или 12 цифр)',
            type: 'string',
            pattern: '^\d{10}$|^\d{12}$',
            example: '7707083893'
        ),
        new OA\Property(
            property: 'counterparty_okved',
            description: 'ОКВЭД контрагента',
            type: 'string',
            pattern: '^\d{2}(\.\d{1,2}){0,2}$',
            example: '46.90',
            nullable: true
        ),
        new OA\Property(
            property: 'counterparty_oktmo',
            description: 'ОКТМО контрагента (8 или 11 цифр)',
            type: 'string',
            pattern: '^\d{8}$|^\d{11}$',
            example: '45382000',
            nullable: true
        ),
        new OA\Property(
            property: 'counterparty_kpp',
            description: 'КПП контрагента (9 цифр)',
            type: 'string',
            pattern: '^\d{9}$',
            example: '770701001',
            nullable: true
        ),
        new OA\Property(
            property: 'counterparty_ogrn',
            description: 'ОГРН контрагента (13 или 15 цифр)',
            type: 'string',
            pattern: '^\d{13}$|^\d{15}$',
            example: '1027700132195',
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
        path: '/api/edb/v2/contracts/batch/store',
        description: 'Принимает пакет данных c контрактами для асинхронной обработки.<br>
            Пакет может содержать от 1 до 1000 контрактов.<br>
            После принятия пакет обрабатывается асинхронно в очереди.<br>
            Статус обработки можно отслеживать через эндпоинт GET /api/edb/v2/batches/{batch_id}',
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
        path: '/api/edb/v2/contracts/batch/validate',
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
