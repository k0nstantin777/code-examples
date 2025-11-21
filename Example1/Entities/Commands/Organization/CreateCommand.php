<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\Organization;

use App\Services\Example1\Entities\Models\Organization;
use App\Services\Example1\Entities\Repositories\OrganizationRepository;
use App\Services\Example1\Events\OrganizationCreated;
use Illuminate\Contracts\Events\Dispatcher;
use Throwable;

final readonly class CreateCommand
{
    public function __construct(
        private OrganizationRepository $repository,
        private Dispatcher $dispatcher,
    ) {}

    /**
     * @param array{
     *     guid: string,
     *     name: string,
     *     inn: string,
     *     okved?: string|null,
     *     oktmo?: string|null,
     *     kpp?: string|null,
     *     ogrn?: string|null,
     *     mdm_key?: string|null,
     * } $data
     *
     * @throws Throwable
     */
    public function execute(array $data): Organization
    {
        /** @var Organization $model */
        $model = \transaction(fn () => $this->repository->create([
            'guid' => $data['guid'],
            'name' => $data['name'],
            'inn' => $data['inn'],
            'okved' => $data['okved'] ?? null,
            'oktmo' => $data['oktmo'] ?? null,
            'kpp' => $data['kpp'] ?? null,
            'ogrn' => $data['ogrn'] ?? null,
            'mdm_key' => $data['mdm_key'] ?? null,
        ]));

        $this->dispatcher->dispatch(new OrganizationCreated($model));

        return $model;
    }
}
