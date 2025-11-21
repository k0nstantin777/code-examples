<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\ApiToken;

use App\Services\Example1\Entities\Repositories\ApiTokenRepository;
use Throwable;

final readonly class DeleteCommand
{
    public function __construct(private ApiTokenRepository $repository) {}

    /**
     * @throws Throwable
     */
    public function execute(string $id): ?bool
    {
        return \transaction(fn () => $this->repository->delete($id));
    }
}
