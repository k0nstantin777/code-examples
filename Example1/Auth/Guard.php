<?php

declare(strict_types=1);

namespace App\Services\Example1\Auth;

use App\Services\Example1\Entities\Commands\ApiToken\TouchLastUsedCommand;
use App\Services\Example1\Entities\Models\ApiToken;
use App\Services\Example1\Entities\Models\ApiUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Throwable;

class Example1Guard implements Guard
{
    protected ?ApiUser $user = null;

    protected ?ApiToken $token = null;

    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Determine if the current user is authenticated.
     */
    public function check(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Determine if the current user is a guest.
     */
    public function guest(): bool
    {
        return ! $this->check();
    }

    /**
     * Get the currently authenticated user.
     * @throws Throwable
     */
    public function user(): ?ApiUser
    {
        if ($this->user !== null) {
            return $this->user;
        }

        // Try token authentication first
        $this->user = $this->authenticateViaToken();

        return $this->user;
    }

    /**
     * Get the ID for the currently authenticated user.
     */
    public function id(): ?string
    {
        return $this->user()?->id;
    }

    /**
     * Validate a user's credentials.
     */
    public function validate(array $credentials = []): bool
    {
        if (empty($credentials['username']) || empty($credentials['password'])) {
            return false;
        }

        $user = ApiUser::where('username', $credentials['username'])
            ->where('active', true)
            ->first();

        if (! $user) {
            return false;
        }

        return Hash::check($credentials['password'], $user->password);
    }

    /**
     * Set the current user.
     */
    public function setUser(Authenticatable $user): void
    {
        $this->user = $user instanceof ApiUser ? $user : null;
    }

    /**
     * Determine if the guard has a user instance.
     */
    public function hasUser(): bool
    {
        return $this->user !== null;
    }

    /**
     * Get the token instance for the authenticated user.
     */
    public function token(): ?ApiToken
    {
        return $this->token;
    }

    /**
     * Authenticate user via Bearer token.
     * @throws Throwable
     */
    protected function authenticateViaToken(): ?ApiUser
    {
        $token = $this->getBearerToken();

        if (! $token) {
            return null;
        }

        $hashedToken = hash('sha256', $token);

        $apiToken = ApiToken::where('token', $hashedToken)
            ->with('apiUser')
            ->first();

        if (! $apiToken || ! $apiToken->isValid()) {
            return null;
        }

        $this->token = $apiToken;

        app(TouchLastUsedCommand::class)->execute($apiToken->id);

        return $apiToken->apiUser;
    }

    /**
     * Get the bearer token from the request.
     */
    protected function getBearerToken(): ?string
    {
        $header = $this->request->header('Authorization', '');

        if (str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }

        return null;
    }

    /**
     * Authenticate via Basic Auth and return credentials.
     */
    public function getBasicAuthCredentials(): ?array
    {
        $header = $this->request->header('Authorization', '');

        if (! str_starts_with($header, 'Basic ')) {
            return null;
        }

        $encoded = substr($header, 6);
        $decoded = base64_decode($encoded, true);

        if ($decoded === false) {
            return null;
        }

        $parts = explode(':', $decoded, 2);

        if (count($parts) !== 2) {
            return null;
        }

        return [
            'username' => $parts[0],
            'password' => $parts[1],
        ];
    }

    /**
     * Authenticate via Basic Auth.
     */
    public function authenticateViaBasicAuth(): ?Authenticatable
    {
        $credentials = $this->getBasicAuthCredentials();

        if (! $credentials) {
            return null;
        }

        if (! $this->validate($credentials)) {
            return null;
        }

        $user = ApiUser::where('username', $credentials['username'])
            ->where('active', true)
            ->first();

        if ($user) {
            $this->user = $user;
        }

        return $user;
    }
}
