<?php

namespace App\Services\Example1\Http\v1\Resources;

use App\Services\Example1\Entities\Models\BatchRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BatchRequestResource extends JsonResource
{
    /** @var BatchRequest */
    public $resource;

    /**
     * Transform the resource into an array.
     *
     * @return array<string,string>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status->value,
            'total_records' => $this->resource->total_records,
            'processed_records' => $this->resource->processed_records,
            'failed_records' => $this->resource->failed_records,
            'errors' => $this->resource->errors,
            'started_at' => $this->resource->started_at?->toISOString(),
            'completed_at' => $this->resource->completed_at?->toISOString(),
            'created_at' => $this->resource->created_at->toISOString(),
        ];
    }
}
