<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Factories\CounterpartyFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Counterparty Model
 *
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
 * @method static CounterpartyFactory factory($count = null, $state = [])
 * @method static Builder<static>|Counterparty newModelQuery()
 * @method static Builder<static>|Counterparty newQuery()
 * @method static Builder<static>|Counterparty query()
 * @method static Builder<static>|Counterparty whereCreatedAt($value)
 * @method static Builder<static>|Counterparty whereGuid($value)
 * @method static Builder<static>|Counterparty whereInn($value)
 * @method static Builder<static>|Counterparty whereKpp($value)
 * @method static Builder<static>|Counterparty whereMdmKey($value)
 * @method static Builder<static>|Counterparty whereName($value)
 * @method static Builder<static>|Counterparty whereOgrn($value)
 * @method static Builder<static>|Counterparty whereOktmo($value)
 * @method static Builder<static>|Counterparty whereOkved($value)
 * @method static Builder<static>|Counterparty whereUpdatedAt($value)
 * @mixin Eloquent
 */
class Counterparty extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'edb_counterparties';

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
        return $this->hasMany(Contract::class, 'counterparty_guid', 'guid');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'counterparty_guid', 'guid');
    }

    protected static function newFactory(): CounterpartyFactory
    {
        return CounterpartyFactory::new();
    }
}
