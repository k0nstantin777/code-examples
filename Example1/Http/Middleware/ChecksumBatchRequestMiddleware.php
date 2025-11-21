<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Middleware;

use App\Services\Example1\Entities\Queries\BatchRequestFetcher;
use App\Services\Example1\Services\BatchRequestHasher;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ChecksumBatchRequestMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $checksum = app(BatchRequestHasher::class)->makeChecksum($request->all());
        $isExists = app(BatchRequestFetcher::class)->exists([
            'checksum' => $checksum,
        ]);
        if ($isExists) {
            return Response::apiError('Данный пакет уже обработан или находится в очереди на обработку');
        }

        $request->merge([
            'checksum' => $checksum,
        ]);

        return $next($request);
    }
}
