<?php

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Factories\AttachmentFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property string $guid
 * @property string $attachmentable_guid
 * @property string $attachmentable_type
 * @property string $data
 * @property-read Model $attachmentable
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static AttachmentFactory factory($count = null, $state = [])
 * @method static Builder<static>|Attachment newModelQuery()
 * @method static Builder<static>|Attachment newQuery()
 * @method static Builder<static>|Attachment query()
 * @method static Builder<static>|Attachment whereCreatedAt($value)
 * @method static Builder<static>|Attachment whereDisk($value)
 * @method static Builder<static>|Attachment whereExtension($value)
 * @method static Builder<static>|Attachment whereId($value)
 * @method static Builder<static>|Attachment whereUuid($value)
 * @method static Builder<static>|Attachment whereMimeType($value)
 * @method static Builder<static>|Attachment whereOriginalName($value)
 * @method static Builder<static>|Attachment wherePath($value)
 * @method static Builder<static>|Attachment whereSize($value)
 * @method static Builder<static>|Attachment whereUpdatedAt($value)
 * @mixin Eloquent
 */
class Attachment extends Model
{
    /** @use HasFactory<AttachmentFactory> */
    use HasFactory;
    use HasUuids;

    protected $primaryKey = 'guid';

    protected static string $factory = AttachmentFactory::class;

    protected $table = 'edb_attachments';
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function attachmentable(): MorphTo
    {
        return $this->morphTo(id: 'attachmentable_guid');
    }
}
