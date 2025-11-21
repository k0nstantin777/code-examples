<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\v1\Controllers;

use App\Services\Example1\Entities\Repositories\BatchRequestRepository;
use App\Services\Example1\Http\v1\Resources\BatchRequestResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Response;

class BatchRequestController extends Controller
{
    public function show(string $id, BatchRequestRepository $batchRequestRepository): JsonResponse
    {
        $batchRequest = $batchRequestRepository->getById($id);

        if (! $batchRequest) {
            throw new ModelNotFoundException('Объект с идентификатором '.$id.' не найден');
        }

        return Response::apiSuccess(new BatchRequestResource($batchRequest));
    }
}
