<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $api_user_id
 * @property string $name
 * @property string $token
 * @property array|null $abilities
 * @property Carbon|null $last_used_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $plainTextToken
 * @property-read ApiUser $apiUser
 * @method static Builder<static>|ApiToken newModelQuery()
 * @method static Builder<static>|ApiToken newQuery()
 * @method static Builder<static>|ApiToken query()
 * @method static Builder<static>|ApiToken whereAbilities($value)
 * @method static Builder<static>|ApiToken whereApiUserId($value)
 * @method static Builder<static>|ApiToken whereCreatedAt($value)
 * @method static Builder<static>|ApiToken whereExpiresAt($value)
 * @method static Builder<static>|ApiToken whereId($value)
 * @method static Builder<static>|ApiToken whereLastUsedAt($value)
 * @method static Builder<static>|ApiToken whereName($value)
 * @method static Builder<static>|ApiToken whereToken($value)
 * @method static Builder<static>|ApiToken whereUpdatedAt($value)
 * @mixin Eloquent
 */
class ApiToken extends Model
{
    use HasUuids;
    use Prunable;

    protected $table = 'edb_api_tokens';

    protected $fillable = [
        'api_user_id',
        'name',
        'token',
        'abilities',
        'last_used_at',
        'expires_at',
    ];

    protected $hidden = [
        'token',
    ];

    /**
     * Temporary property to store plain text token after creation.
     */
    public ?string $plainTextToken = null;

    protected function casts(): array
    {
        return [
            'abilities' => 'array',
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Get the API user that owns the token.
     */
    public function apiUser(): BelongsTo
    {
        return $this->belongsTo(ApiUser::class, 'api_user_id');
    }

    /**
     * Check if the token has expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if the token is valid (not expired and user is active).
     */
    public function isValid(): bool
    {
        if ($this->isExpired()) {
            return false;
        }

        return $this->apiUser && $this->apiUser->active;
    }

    /**
     * Check if token has specific ability.
     */
    public function can(string $ability): bool
    {
        if (! $this->abilities) {
            return false;
        }

        return in_array('*', $this->abilities) || in_array($ability, $this->abilities);
    }

    public function prunable(): Builder
    {
        return static::where(static function (Builder $builder) {
            $builder->where('expires_at', '<', now());
        });
    }
}
