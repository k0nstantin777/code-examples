<?php

declare(strict_types=1);

namespace App\Services\Example1\Services\BatchRequestItemsProcessors;

use App\Services\Example1\Entities\Commands\Organization\UpdateCommand;
use App\Services\Example1\Entities\Commands\Organization\CreateCommand;
use App\Services\Example1\Entities\Queries\OrganizationFetcher;
use Illuminate\Support\LazyCollection;
use Throwable;

final readonly class OrganizationItemsProcessor implements ItemsProcessor
{
    public function __construct(
        private CreateCommand $createOrganizationCommand,
        private UpdateCommand $updateOrganizationCommand,
        private OrganizationFetcher $organizationFetcher,
    ) {}

    /**
     * @param LazyCollection<int,array{
     *     guid: string,
     *     name: string,
     *     inn: string,
     *     okved?: string|null,
     *     oktmo?: string|null,
     *     kpp?: string|null,
     *     ogrn?: string|null,
     *     mdm_key?: string|null,
     * }> $items
     *
     * @throws Throwable
     */
    public function process(LazyCollection $items): void
    {
        foreach ($items as $organizationData) {
            if ($this->isValid($organizationData) === false) {
                continue;
            }
            if ($this->exists($organizationData['guid'])) {
                $this->updateOrganizationCommand->execute($organizationData['guid'], $this->map($organizationData));
            } else {
                $this->createOrganizationCommand->execute($this->map($organizationData));
            }
        }
    }

    private function exists(string $guid): bool
    {
        return $this->organizationFetcher->exists([
            'guid' => $guid,
        ]);
    }

    private function isValid(array $data): bool
    {
        return isset($data['guid'], $data['name'], $data['inn']);
    }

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
     */
    private function map(array $data): array
    {
        return [
            'guid' => $data['guid'],
            'name' => $data['name'],
            'inn' => $data['inn'],
            'okved' => $data['okved'] ?? null,
            'oktmo' => $data['oktmo'] ?? null,
            'kpp' => $data['kpp'] ?? null,
            'ogrn' => $data['ogrn'] ?? null,
            'mdm_key' => $data['mdm_key'] ?? null,
        ];
    }
}
