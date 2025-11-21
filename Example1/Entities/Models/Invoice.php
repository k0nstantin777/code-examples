<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Factories\InvoiceFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Invoice Model
 *
 * @property string $guid
 * @property string $contract_guid
 * @property string|null $organization_guid
 * @property string|null $counterparty_guid
 * @property string|null $organization_inn
 * @property string|null $counterparty_inn
 * @property string $number
 * @property Carbon $date
 * @property bool $paid
 * @property string $currency
 * @property float $amount
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Contract $contract
 * @property-read Organization $organization
 * @property-read Counterparty $counterparty
 * @method static InvoiceFactory factory($count = null, $state = [])
 * @method static Builder<static>|Invoice newModelQuery()
 * @method static Builder<static>|Invoice newQuery()
 * @method static Builder<static>|Invoice query()
 * @method static Builder<static>|Invoice whereAmount($value)
 * @method static Builder<static>|Invoice whereContractGuid($value)
 * @method static Builder<static>|Invoice whereCounterpartyGuid($value)
 * @method static Builder<static>|Invoice whereCreatedAt($value)
 * @method static Builder<static>|Invoice whereCurrency($value)
 * @method static Builder<static>|Invoice whereDate($value)
 * @method static Builder<static>|Invoice whereGuid($value)
 * @method static Builder<static>|Invoice whereNumber($value)
 * @method static Builder<static>|Invoice whereOrganizationGuid($value)
 * @method static Builder<static>|Invoice wherePaid($value)
 * @method static Builder<static>|Invoice whereUpdatedAt($value)
 * @mixin Eloquent
 */
class Invoice extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'edb_invoices';

    protected $primaryKey = 'guid';

    protected $fillable = [
        'guid',
        'contract_guid',
        'organization_guid',
        'counterparty_guid',
        'organization_inn',
        'counterparty_inn',
        'number',
        'date',
        'paid',
        'currency',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'paid' => 'boolean',
            'amount' => 'float',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contract_guid', 'guid');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_guid', 'guid');
    }

    public function counterparty(): BelongsTo
    {
        return $this->belongsTo(Counterparty::class, 'counterparty_guid', 'guid');
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): InvoiceFactory
    {
        return InvoiceFactory::new();
    }
}
