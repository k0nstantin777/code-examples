<?php

declare(strict_types=1);

namespace App\Services\Example1\Services;

final readonly class BatchRequestHasher
{
    private const string HASH_ALGO = 'sha256';

    public function makeChecksum(array $data): string
    {
        return hash(self::HASH_ALGO, serialize($data));
    }
}
