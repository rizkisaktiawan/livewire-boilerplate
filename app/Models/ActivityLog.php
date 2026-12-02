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
        $action = $value ?? $this->getProperty('action');

        return is_string($action) ? $action : null;
    }

    public function getIpAddressAttribute(mixed $value): ?string
    {
        $ipAddress = $value ?? $this->getProperty('ip_address');

        return is_string($ipAddress) ? $ipAddress : null;
    }
}
