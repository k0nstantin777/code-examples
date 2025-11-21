<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\ApiToken;

use App\Services\Example1\Entities\Models\ApiToken;
use App\Services\Example1\Entities\Repositories\ApiTokenRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Throwable;

final readonly class TouchLastUsedCommand
{
    public function __construct(private ApiTokenRepository $repository) {}

    /**
     * @throws Throwable
     */
    public function execute(string $id): ApiToken
    {
        return \transaction(fn () => $this->repository->update($id, [
            'last_used_at' => now(),
            'expires_at' => $this->getDefaultExpiresAt(),
        ]));
    }

    private function getDefaultExpiresAt(): ?Carbon
    {
        $expirationMinutes = Config::get('edb_api.token_expiration');

        if ($expirationMinutes === null) {
            return null;
        }

        return Carbon::now()->addMinutes((int) $expirationMinutes);
    }
}
