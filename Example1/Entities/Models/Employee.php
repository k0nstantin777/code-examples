<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Factories\EmployeeFactory;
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
 * @property string|null $work_email
 * @property string|null $mdm_key
 * @property bool $active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $full_name
 * @method static Builder<static>|Employee active()
 * @method static EmployeeFactory factory($count = null, $state = [])
 * @method static Builder<static>|Employee newModelQuery()
 * @method static Builder<static>|Employee newQuery()
 * @method static Builder<static>|Employee query()
 * @method static Builder<static>|Employee whereActive($value)
 * @method static Builder<static>|Employee whereCity($value)
 * @method static Builder<static>|Employee whereCreatedAt($value)
 * @method static Builder<static>|Employee whereDepartmentName($value)
 * @method static Builder<static>|Employee whereFirstName($value)
 * @method static Builder<static>|Employee whereGuid($value)
 * @method static Builder<static>|Employee whereLastName($value)
 * @method static Builder<static>|Employee whereMdmKey($value)
 * @method static Builder<static>|Employee whereMiddleName($value)
 * @method static Builder<static>|Employee whereMobilePhone($value)
 * @method static Builder<static>|Employee whereOrganizationId($value)
 * @method static Builder<static>|Employee wherePosition($value)
 * @method static Builder<static>|Employee whereUpdatedAt($value)
 * @method static Builder<static>|Employee whereWorkEmail($value)
 * @mixin Eloquent
 */
class Employee extends Model
{
    use HasFactory;
    use HasUuids;

    protected $primaryKey = 'guid';

    protected $table = 'edb_employees';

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
        'work_email',
        'mdm_key',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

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
     * Scope a query to only include active employees.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): EmployeeFactory
    {
        return EmployeeFactory::new();
    }
}
