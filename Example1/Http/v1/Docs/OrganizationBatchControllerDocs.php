<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Docs;

use OpenApi\Attributes as OA;

/**
 * @api
 */
#[OA\Schema(
    schema: 'EdbOrganizationItem',
    required: ['guid', 'name', 'inn'],
    properties: [
        new OA\Property(
            property: 'guid',
            description: 'Уникальный идентификатор организации (UUID)',
            type: 'string',
            format: 'uuid',
            example: '550e8400-e29b-41d4-a716-446655440000'
        ),
        new OA\Property(
            property: 'name',
            description: 'Наименование организации',
            type: 'string',
            example: 'ООО "Рога и Копыта"'
        ),
        new OA\Property(
            property: 'inn',
            description: 'ИНН организации (10 или 12 цифр)',
            type: 'string',
            example: '7707083893'
        ),
        new OA\Property(
            property: 'okved',
            description: 'ОКВЭД организации',
            type: 'string',
            example: '62.01',
            nullable: true
        ),
        new OA\Property(
            property: 'oktmo',
            description: 'ОКТМО организации',
            type: 'string',
            example: '45382000',
            nullable: true
        ),
        new OA\Property(
            property: 'kpp',
            description: 'КПП организации (9 цифр)',
            type: 'string',
            example: '770701001',
            nullable: true
        ),
        new OA\Property(
            property: 'ogrn',
            description: 'ОГРН организации (13 или 15 цифр)',
            type: 'string',
            example: '1027700132195',
            nullable: true
        ),
        new OA\Property(
            property: 'mdm_key',
            description: 'MDM ключ организации (UUID)',
            type: 'string',
            format: 'uuid',
            example: '650e8400-e29b-41d4-a716-446655440001',
            nullable: true
        ),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'EdbBatchOrganizationRequest',
    required: ['items', 'checksum'],
    properties: [
        new OA\Property(
            property: 'items',
            description: 'Массив организаций для загрузки (от 1 до 5000 элементов)',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/EdbOrganizationItem'),
            maxItems: 5000,
            minItems: 1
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
final readonly class OrganizationBatchControllerDocs
{
    #[OA\Post(
        path: '/api/edb/v1/organizations/batch/store',
        description: 'Принимает пакет данных с организациями для асинхронной обработки.<br>
            Пакет может содержать от 1 до 5000 организаций.<br>
            После принятия пакет обрабатывается асинхронно в очереди.<br>
            Статус обработки можно отслеживать через эндпоинт GET /api/edb/v1/batches/{batch_id}',
        summary: 'Создание пакетной загрузки организаций',
        security: [['edb_bearer' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchOrganizationRequest')
        ),
        tags: ['Организации'],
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
        path: '/api/edb/v1/organizations/batch/validate',
        description: 'Проверяет корректность данных пакета организаций без сохранения в базу данных.<br>
            Можно использовать для предварительной проверки данных перед отправкой на загрузку.<br>
            Валидируются все поля согласно правилам: форматы ИНН, КПП, ОГРН, уникальность GUID и т.д.',
        summary: 'Валидация пакета организаций',
        security: [['edb_bearer' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/EdbBatchOrganizationRequest')
        ),
        tags: ['Организации'],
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
