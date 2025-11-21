<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use App\Services\Example1\Entities\Factories\ApiUserFactory;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * ApiUser Model
 *
 * @property string $id
 * @property string $name
 * @property string $username
 * @property string $password
 * @property bool $active
 * @property Carbon|null $last_used_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, ApiToken> $tokens
 * @property-read int|null $tokens_count
 *
 * @method static ApiUserFactory factory($count = null, $state = [])
 * @method static Builder<static>|ApiUser newModelQuery()
 * @method static Builder<static>|ApiUser newQuery()
 * @method static Builder<static>|ApiUser query()
 * @method static Builder<static>|ApiUser whereActive($value)
 * @method static Builder<static>|ApiUser whereCreatedAt($value)
 * @method static Builder<static>|ApiUser whereId($value)
 * @method static Builder<static>|ApiUser whereName($value)
 * @method static Builder<static>|ApiUser wherePassword($value)
 * @method static Builder<static>|ApiUser whereUpdatedAt($value)
 * @method static Builder<static>|ApiUser whereUsername($value)
 *
 * @mixin \Eloquent
 */
class ApiUser extends Model implements AuthenticatableContract
{
    use Authenticatable;
    use HasFactory;
    use HasUuids;

    protected $table = 'edb_api_users';

    protected $fillable = [
        'name',
        'username',
        'password',
        'active',
        'last_used_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'active' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }

    /**
     * Get all tokens for the API user.
     */
    public function tokens(): HasMany
    {
        return $this->hasMany(ApiToken::class, 'api_user_id');
    }

    /**
     * Revoke all tokens for the API user.
     */
    public function revokeAllTokens(): void
    {
        $this->tokens()->delete();
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): ApiUserFactory
    {
        return ApiUserFactory::new();
    }
}
