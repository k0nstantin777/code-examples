<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\ApiUser;

use App\Services\Example1\Entities\Models\ApiUser;
use App\Services\Example1\Entities\Repositories\ApiUserRepository;
use Throwable;

final readonly class CreateCommand
{
    public function __construct(private ApiUserRepository $repository) {}

    /**
     * @param array{
     *     name:string,
     *     username:string,
     *     password:string,
     *     active?:bool|null,
     * } $data
     *
     * @throws Throwable
     */
    public function execute(array $data): ApiUser
    {
        return \transaction(fn () => $this->repository->create([
            'name' => $data['name'],
            'username' => $data['username'],
            'password' => $data['password'],
            'active' => $data['active'] ?? true,
        ]));
    }
}
