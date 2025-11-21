<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v2\Docs;

use OpenApi\Attributes as OA;

/**
 * @api
 */
#[OA\Schema(
    schema: 'EdbLoginResponse',
    properties: [
        new OA\Property(
            property: 'data',
            properties: [
                new OA\Property(
                    property: 'token',
                    description: 'Bearer токен для использования в защищенных эндпоинтах',
                    type: 'string',
                    example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...'
                ),
                new OA\Property(
                    property: 'expires_at',
                    description: 'Дата окончания действия токена. Может быть null - токен без ограничения срока действия',
                    type: 'string',
                    example: '2025-10-10 10:00:00'
                ),
            ],
            type: 'object'
        ),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'EdbUserResponse',
    properties: [
        new OA\Property(
            property: 'data',
            properties: [
                new OA\Property(
                    property: 'id',
                    type: 'string',
                    format: 'uuid',
                    example: '9da66fc5-b913-410e-86dd-74322c1e7f53'
                ),
                new OA\Property(
                    property: 'name',
                    type: 'string',
                    example: 'API User'
                ),
                new OA\Property(
                    property: 'username',
                    type: 'string',
                    example: 'api_user'
                ),
            ],
            type: 'object'
        ),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'EdbSuccessResponse',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'string',
            example: 'Успешно'
        ),
    ],
    type: 'object'
)]
final readonly class AuthControllerDocs
{
    #[OA\Post(
        path: '/api/edb/v2/login',
        description: 'Аутентификация через Basic Auth для получения Bearer токена.<br>
            Необходимо передать учетные данные в заголовке Authorization с типом Basic.<br>
            В ответе возвращается Bearer токен для дальнейшего использования в защищенных эндпоинтах.',
        summary: 'Аутентификация и получение токена',
        security: [['edb_basic' => []]],
        tags: ['Аутентификация'],
    )]
    #[OA\Response(
        response: 200,
        description: 'Токен успешно создан',
        content: new OA\JsonContent(ref: '#/components/schemas/EdbLoginResponse')
    )]
    #[OA\Response(ref: '#/components/responses/400', response: 400)]
    #[OA\Response(ref: '#/components/responses/401', response: 401)]
    #[OA\Response(ref: '#/components/responses/422', response: 422)]
    #[OA\Response(ref: '#/components/responses/429', response: 429)]
    #[OA\Response(ref: '#/components/responses/500', response: 500)]
    public function login(): void
    {
        // docs
    }

    #[OA\Get(
        path: '/api/edb/v2/me',
        description: 'Получение информации о текущем аутентифицированном пользователе.<br>
            Требуется Bearer токен в заголовке Authorization.',
        summary: 'Получить информацию о текущем пользователе',
        security: [['edb_bearer' => []]],
        tags: ['Аутентификация'],
    )]
    #[OA\Response(
        response: 200,
        description: 'Информация о пользователе',
        content: new OA\JsonContent(ref: '#/components/schemas/EdbUserResponse')
    )]
    #[OA\Response(ref: '#/components/responses/401', response: 401)]
    #[OA\Response(ref: '#/components/responses/429', response: 429)]
    #[OA\Response(ref: '#/components/responses/500', response: 500)]
    public function me(): void
    {
        // docs
    }

    #[OA\Post(
        path: '/api/edb/v2/logout',
        description: 'Выход из системы и отзыв текущего Bearer токена.<br>
            После выхода токен становится недействительным и не может быть использован повторно.<br>
            Требуется Bearer токен в заголовке Authorization.',
        summary: 'Выход из системы (отзыв токена)',
        security: [['edb_bearer' => []]],
        tags: ['Аутентификация'],
    )]
    #[OA\Response(
        response: 200,
        description: 'Токен успешно отозван',
        content: new OA\JsonContent(ref: '#/components/schemas/EdbSuccessResponse')
    )]
    #[OA\Response(ref: '#/components/responses/401', response: 401)]
    #[OA\Response(ref: '#/components/responses/429', response: 429)]
    #[OA\Response(ref: '#/components/responses/500', response: 500)]
    public function logout(): void
    {
        // docs
    }
}
