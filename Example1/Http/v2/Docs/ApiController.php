<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v2\Docs;

use OpenApi\Attributes as OA;

/**
 * @api
 */
#[OA\Info(version: '2.0', title: 'API КШД')]
#[OA\Components(responses: [
    new OA\Response(
        response: 422,
        description: 'Ошибка валидации',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', properties: [
                new OA\Property(
                    property: 'property_name',
                    type: 'array',
                    items: new OA\Items(type: 'string', example: 'Значение поля property_name не существует.')
                ),
            ], type: 'object'),
            new OA\Property(property: 'message', type: 'string', example: 'Значение поля property_name не существует.'),
        ])
    ),
    new OA\Response(
        response: 401,
        description: 'Ошибка аутентификации - переданы некорректные данные аутентификации',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', type: 'string', example: 'Ошибка аутентификации'),
        ])
    ),
    new OA\Response(
        response: 404,
        description: 'Ресурс не найден - url не существует или сущность не найдена',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', type: 'string', example: 'Ресурс не найден'),
        ])
    ),
    new OA\Response(
        response: 500,
        description: 'Внутренняя ошибка сервера',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', type: 'string', example: 'Ошибка сервера'),
        ])
    ),
    new OA\Response(
        response: 429,
        description: 'Превышено количество запросов',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', type: 'string', example: 'Превышено количество запросов'),
        ])
    ),
    new OA\Response(
        response: 400,
        description: 'Запрос выполнен не корректно (ответ может отличаться от приложенного, при передаче некорректного URL)',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', type: 'string', example: 'Плохой запрос'),
        ])
    ),
    new OA\Response(
        response: 403,
        description: 'Доступ к ресурсу запрещен (ответ может отличаться от приложенного, при различных сетевых блокировках)',
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'error', type: 'string', example: 'Доступ запрещен'),
        ])
    ),
])]
final readonly class ApiController {}
