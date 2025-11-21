<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $ip_address
 * @property string|null $user_agent
 * @property string|null $client_name
 * @property string|null $ssl_certificate
 * @property string $method
 * @property string $url
 * @property array|null $headers
 * @property array|null $request_data
 * @property int|null $response_status
 * @property array|null $response_data
 * @property float|null $execution_time
 * @property string|null $authenticated_user
 * @property Carbon $created_at
 *
 * @method static Builder<static>|EdbApiLog newModelQuery()
 * @method static Builder<static>|EdbApiLog newQuery()
 * @method static Builder<static>|EdbApiLog query()
 * @method static Builder<static>|EdbApiLog whereAuthenticatedUser($value)
 * @method static Builder<static>|EdbApiLog whereClientName($value)
 * @method static Builder<static>|EdbApiLog whereCreatedAt($value)
 * @method static Builder<static>|EdbApiLog whereExecutionTime($value)
 * @method static Builder<static>|EdbApiLog whereHeaders($value)
 * @method static Builder<static>|EdbApiLog whereId($value)
 * @method static Builder<static>|EdbApiLog whereIpAddress($value)
 * @method static Builder<static>|EdbApiLog whereMethod($value)
 * @method static Builder<static>|EdbApiLog whereRequestData($value)
 * @method static Builder<static>|EdbApiLog whereResponseData($value)
 * @method static Builder<static>|EdbApiLog whereResponseStatus($value)
 * @method static Builder<static>|EdbApiLog whereSslCertificate($value)
 * @method static Builder<static>|EdbApiLog whereUrl($value)
 * @method static Builder<static>|EdbApiLog whereUserAgent($value)
 *
 * @mixin Eloquent
 */
class EdbApiLog extends Model
{
    use HasUuids;
    use Prunable;

    protected $table = 'edb_api_logs';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ip_address',
        'user_agent',
        'client_name',
        'ssl_certificate',
        'method',
        'url',
        'headers',
        'request_data',
        'response_status',
        'response_data',
        'execution_time',
        'authenticated_user',
        'created_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'headers' => 'array',
            'request_data' => 'array',
            'response_data' => 'array',
            'execution_time' => 'float',
            'created_at' => 'datetime',
        ];
    }

    public function prunable(): Builder
    {
        return static::where(static function (Builder $builder) {
            $builder->where('created_at', '<', now()->subMonth());
        });
    }
}
