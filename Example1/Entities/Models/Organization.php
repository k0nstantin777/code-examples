<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Factories\OrganizationFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $guid
 * @property string $name
 * @property string $inn
 * @property string|null $okved
 * @property string|null $oktmo
 * @property string|null $kpp
 * @property string|null $ogrn
 * @property string|null $mdm_key
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read Collection<int, Contract> $contracts
 * @property-read int|null $contracts_count
 * @property-read Collection<int, Invoice> $invoices
 * @property-read int|null $invoices_count
 * @method static OrganizationFactory factory($count = null, $state = [])
 * @method static Builder<static>|Organization newModelQuery()
 * @method static Builder<static>|Organization newQuery()
 * @method static Builder<static>|Organization query()
 * @method static Builder<static>|Organization whereCreatedAt($value)
 * @method static Builder<static>|Organization whereGuid($value)
 * @method static Builder<static>|Organization whereInn($value)
 * @method static Builder<static>|Organization whereKpp($value)
 * @method static Builder<static>|Organization whereMdmKey($value)
 * @method static Builder<static>|Organization whereName($value)
 * @method static Builder<static>|Organization whereOgrn($value)
 * @method static Builder<static>|Organization whereOktmo($value)
 * @method static Builder<static>|Organization whereOkved($value)
 * @method static Builder<static>|Organization whereUpdatedAt($value)
 * @mixin Eloquent
 */
class Organization extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'edb_organizations';

    protected $primaryKey = 'guid';

    protected $fillable = [
        'guid',
        'name',
        'inn',
        'okved',
        'oktmo',
        'kpp',
        'ogrn',
        'mdm_key',
    ];

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'organization_guid', 'guid');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'organization_guid', 'guid');
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): OrganizationFactory
    {
        return OrganizationFactory::new();
    }
}
