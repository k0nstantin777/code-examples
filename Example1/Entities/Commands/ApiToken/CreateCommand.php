<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\ApiToken;

use App\Services\Example1\Entities\Models\ApiToken;
use App\Services\Example1\Entities\Repositories\ApiTokenRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Throwable;

final readonly class CreateCommand
{
    public function __construct(private ApiTokenRepository $repository) {}

    /**
     * @param array{
     *     user_id:string,
     *     name:string,
     *     abilities?:array|null,
     *     expires_at?:Carbon|null,
     * } $data
     *
     * @throws Throwable
     */
    public function execute(array $data): ApiToken
    {
        return \transaction(function () use ($data) {
            $plainTextToken = Str::random(64);
            $token = $this->repository->create([
                'api_user_id' => $data['user_id'],
                'name' => $data['name'],
                'token' => hash('sha256', $plainTextToken),
                'abilities' => $data['abilities'] ?? $this->getDefaultAbilities(),
                'expires_at' => $data['expires_at'] ?? $this->getDefaultExpiresAt(),
            ]);

            $token->plainTextToken = $plainTextToken;

            return $token;
        });
    }

    private function getDefaultExpiresAt(): ?Carbon
    {
        $expirationMinutes = Config::get('edb_api.token_expiration');

        if ($expirationMinutes === null) {
            return null;
        }

        return Carbon::now()->addMinutes((int) $expirationMinutes);
    }

    private function getDefaultAbilities(): array
    {
        return Config::get('edb_api.default_abilities', []);
    }
}
