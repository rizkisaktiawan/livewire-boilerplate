<?php

namespace App\Models;

use Database\Factories\ActivityLogFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

class ActivityLog extends SpatieActivity
{
    /** @use HasFactory<ActivityLogFactory> */
    use HasFactory, HasUlids;

    protected $table = 'activity_log';

    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'event',
        'causer_type',
        'causer_id',
        'action',
        'ip_address',
        'properties',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'causer_id');
    }

    public function getActionAttribute(mixed $value): ?string
    {
        $action = is_string($value) ? $value : $this->legacyProperty('action');

        return is_string($action) ? $action : null;
    }

    public function getIpAddressAttribute(mixed $value): ?string
    {
        $ipAddress = is_string($value) ? $value : $this->legacyProperty('ip_address');

        return is_string($ipAddress) ? $ipAddress : null;
    }

    /**
     * Read an action/ip_address stored in properties by rows written before
     * those columns existed. Aggregated selects may not include `properties`.
     */
    private function legacyProperty(string $key): mixed
    {
        if (! array_key_exists('properties', $this->getAttributes())) {
            return null;
        }

        return $this->getProperty($key);
    }
}
