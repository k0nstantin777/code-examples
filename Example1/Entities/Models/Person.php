<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Factories\PersonFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $guid
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $middle_name
 * @property string|null $organization_id
 * @property string|null $department_name
 * @property string|null $position
 * @property string|null $city
 * @property string|null $mobile_phone
 * @property string|null $work_phone
 * @property string|null $work_email
 * @property string|null $mdm_key
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $full_name
 * @method static PersonFactory factory($count = null, $state = [])
 * @method static Builder<static>|Person newModelQuery()
 * @method static Builder<static>|Person newQuery()
 * @method static Builder<static>|Person query()
 * @method static Builder<static>|Person whereCity($value)
 * @method static Builder<static>|Person whereCreatedAt($value)
 * @method static Builder<static>|Person whereDepartmentName($value)
 * @method static Builder<static>|Person whereFirstName($value)
 * @method static Builder<static>|Person whereGuid($value)
 * @method static Builder<static>|Person whereLastName($value)
 * @method static Builder<static>|Person whereMdmKey($value)
 * @method static Builder<static>|Person whereMiddleName($value)
 * @method static Builder<static>|Person whereMobilePhone($value)
 * @method static Builder<static>|Person whereOrganizationId($value)
 * @method static Builder<static>|Person wherePosition($value)
 * @method static Builder<static>|Person whereUpdatedAt($value)
 * @method static Builder<static>|Person whereWorkEmail($value)
 * @method static Builder<static>|Person whereWorkPhone($value)
 * @mixin Eloquent
 */
class Person extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'edb_persons';

    protected $primaryKey = 'guid';

    protected $fillable = [
        'guid',
        'first_name',
        'last_name',
        'middle_name',
        'organization_id',
        'department_name',
        'position',
        'city',
        'mobile_phone',
        'work_phone',
        'work_email',
        'mdm_key',
    ];

    /**
     * Get the person's full name.
     */
    public function getFullNameAttribute(): string
    {
        $parts = array_filter([
            $this->last_name,
            $this->first_name,
            $this->middle_name,
        ]);

        return implode(' ', $parts);
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): PersonFactory
    {
        return PersonFactory::new();
    }
}
