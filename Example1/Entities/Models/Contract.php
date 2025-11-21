<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Factories\ContractFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

/**
 * Contract Model
 *
 * @property string $guid
 * @property string $number
 * @property Carbon $date
 * @property string|null $title
 * @property string $organization_guid
 * @property string $counterparty_guid
 * @property string|null $mdm_key
 * @property bool $closed
 * @property bool $signed
 * @property float|null $amount
 * @property Carbon|null $expired_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Organization $organization
 * @property-read Counterparty $counterparty
 * @property-read Collection<int, Invoice> $invoices
 * @property-read Collection<int, Attachment> $attachments
 * @property-read int|null $invoices_count
 *
 * @method static ContractFactory factory($count = null, $state = [])
 * @method static Builder<static>|Contract newModelQuery()
 * @method static Builder<static>|Contract newQuery()
 * @method static Builder<static>|Contract query()
 * @method static Builder<static>|Contract whereCounterpartyGuid($value)
 * @method static Builder<static>|Contract whereCreatedAt($value)
 * @method static Builder<static>|Contract whereDate($value)
 * @method static Builder<static>|Contract whereGuid($value)
 * @method static Builder<static>|Contract whereMdmKey($value)
 * @method static Builder<static>|Contract whereNumber($value)
 * @method static Builder<static>|Contract whereOrganizationGuid($value)
 * @method static Builder<static>|Contract whereTitle($value)
 * @method static Builder<static>|Contract whereUpdatedAt($value)
 *
 * @mixin Eloquent
 */
class Contract extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'edb_contracts';

    protected $primaryKey = 'guid';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'guid',
        'number',
        'date',
        'title',
        'organization_guid',
        'counterparty_guid',
        'mdm_key',
        'closed',
        'signed',
        'expired_at',
        'amount',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'expired_at' => 'date',
            'closed' => 'boolean',
            'signed' => 'boolean',
            'amount' => 'decimal:2',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_guid', 'guid');
    }

    public function counterparty(): BelongsTo
    {
        return $this->belongsTo(Counterparty::class, 'counterparty_guid', 'guid');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'contract_guid', 'guid');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachmentable', 'attachmentable_type', 'attachmentable_guid');
    }

    protected static function newFactory(): ContractFactory
    {
        return ContractFactory::new();
    }
}
