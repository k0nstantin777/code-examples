<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Commands\Attachment;

use App\Services\Example1\Entities\Models\Attachment;
use App\Services\Example1\Entities\Repositories\AttachmentRepository;
use RootCode\StorageRepository\DataTransferObjects\SearchCollectionDto;
use Throwable;

final readonly class UpsertCommand
{
    public function __construct(
        private AttachmentRepository $repository,
    ) {}

    /**
     * @param array{
     *     attachmentable_guid: string,
     *     attachmentable_type: class-string,
     *     data: string,
     * } $data
     *
     * @throws Throwable
     */
    public function execute(array $data): Attachment
    {
        return \transaction(function () use ($data) {
            $attachment = $this->repository->search(new SearchCollectionDto(
                where: [
                    ['attachmentable_guid', $data['attachmentable_guid']],
                    ['attachmentable_type', $data['attachmentable_type']],
                ],
                limit: 1,
            ))->first();

            $attachmentData = [
                'attachmentable_guid' => $data['attachmentable_guid'],
                'attachmentable_type' => $data['attachmentable_type'],
                'data' => to_hex_string($data['data']),
            ];

            if ($attachment !== null) {
                return $this->repository->update($attachment->guid, $attachmentData);
            }

            return $this->repository->create($attachmentData);
        });
    }
}
