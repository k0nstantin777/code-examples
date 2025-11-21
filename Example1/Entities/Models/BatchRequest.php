<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Casts\AsLazyCollection;
use App\Services\Example1\Entities\Enums\BatchRequestStatus;
use App\Services\Example1\Entities\Factories\BatchRequestFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Support\Carbon;
use Illuminate\Support\LazyCollection;

/**
 * ImportRequest Model
 *
 * @property string $id
 * @property string $entity_type
 * @property BatchRequestStatus $status
 * @property LazyCollection $payload
 * @property string $checksum
 * @property int $total_records
 * @property int $processed_records
 * @property int $failed_records
 * @property array|null $errors
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @method static BatchRequestFactory factory($count = null, $state = [])
 * @method static Builder|BatchRequest newModelQuery()
 * @method static Builder|BatchRequest newQuery()
 * @method static Builder|BatchRequest query()
 * @method static Builder|BatchRequest whereEntityType($value)
 * @method static Builder|BatchRequest whereStatus($value)
 * @method static Builder|BatchRequest whereCreatedAt($value)
 *
 * @mixin Eloquent
 */
class BatchRequest extends Model
{
    use HasFactory;
    use HasUuids;
    use Prunable;

    protected $table = 'edb_batch_requests';

    protected $fillable = [
        'entity_type',
        'status',
        'payload',
        'checksum',
        'total_records',
        'processed_records',
        'failed_records',
        'errors',
        'started_at',
        'completed_at',
        'first_name',
    ];

    protected function casts(): array
    {
        return [
            'payload' => AsLazyCollection::class,
            'errors' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'status' => BatchRequestStatus::class,
        ];
    }

    public function isCompleted(): bool
    {
        return $this->status === BatchRequestStatus::COMPLETED;
    }

    /**
     * Создать новый экземпляр фабрики для модели.
     */
    protected static function newFactory(): BatchRequestFactory
    {
        return BatchRequestFactory::new();
    }

    public function prunable(): Builder
    {
        return static::where(static function (Builder $builder) {
            $builder->where('created_at', '<', now()->subMonth());
        });
    }
}
