<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Controllers;

use App\Services\Example1\Auth\Example1Guard;
use App\Services\Example1\Entities\Commands\ApiToken\CreateCommand;
use App\Services\Example1\Entities\Commands\ApiToken\DeleteCommand;
use App\Services\Example1\Entities\Models\ApiToken;
use App\Services\Example1\Entities\Models\ApiUser;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Throwable;

class AuthController extends Controller
{
    /**
     * Authenticate via Basic Auth and issue a token.
     *
     * @throws AuthenticationException
     * @throws Throwable
     */
    public function login(CreateCommand $createApiTokenCommand): JsonResponse
    {
        /** @var Example1Guard $guard */
        $guard = Auth::guard('edb');

        /** @var ApiUser $user */
        $user = $guard->authenticateViaBasicAuth();

        if ($user === null) {
            throw new AuthenticationException;
        }

        $token = $createApiTokenCommand->execute([
            'user_id' => $user->id,
            'name' => $user->name,
        ]);

        return Response::apiSuccess([
            'token' => $token->plainTextToken,
            'expires_at' => $token->expires_at?->toDateTimeString(),
        ]);
    }

    /**
     * Get current authenticated user information.
     */
    public function me(Request $request): JsonResponse
    {
        /** @var ApiUser $user */
        $user = $request->user();

        return Response::apiSuccess([
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
        ]);
    }

    /**
     * Revoke the current token.
     * @throws Throwable
     */
    public function logout(DeleteCommand $deleteApiTokenCommand): JsonResponse
    {
        /** @var Example1Guard $guard */
        $guard = Auth::guard('edb');

        /** @var ApiToken $user */
        $token = $guard->token();

        $deleteApiTokenCommand->execute($token->id);

        return Response::apiSuccess('Успешно');
    }
}
