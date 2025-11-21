<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Models;

use App\Integrations\EsNsi\Enums\SyncStatus;
use App\Integrations\EsNsi\Factories\SyncEdbEntityEventFactory;
use App\Integrations\Tenders\Models\SyncTenderEvent;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $edb_entity_guid
 * @property string $edb_entity_type
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property SyncStatus $status
 * @property array|null $response
 * @property Carbon|null $last_requested_at
 *
 * @method static SyncEdbEntityEventFactory factory($count = null, $state = [])
 * @method static Builder<static>|SyncTenderEvent newModelQuery()
 * @method static Builder<static>|SyncTenderEvent newQuery()
 * @method static Builder<static>|SyncTenderEvent query()
 * @method static Builder<static>|SyncTenderEvent whereCreatedAt($value)
 * @method static Builder<static>|SyncTenderEvent whereErrorMessage($value)
 * @method static Builder<static>|SyncTenderEvent whereId($value)
 * @method static Builder<static>|SyncTenderEvent whereLastRequestedAt($value)
 * @method static Builder<static>|SyncTenderEvent whereStatus($value)
 * @method static Builder<static>|SyncTenderEvent whereTenderlandEntityId($value)
 * @method static Builder<static>|SyncTenderEvent whereUpdatedAt($value)
 * @method static Builder<static>|SyncTenderEvent whereResponse($value)
 *
 * @mixin Eloquent
 */
class SyncEdbEntityEvent extends Model
{
    use HasFactory;

    protected $table = 'sync_edb_entity_events';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'last_requested_at' => 'datetime',
        'response' => 'array',
        'status' => SyncStatus::class,
    ];

    protected static function newFactory(): SyncEdbEntityEventFactory
    {
        return SyncEdbEntityEventFactory::new();
    }
}
