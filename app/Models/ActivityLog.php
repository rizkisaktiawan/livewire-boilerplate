<?php

namespace App\Models;

use Database\Factories\ActivityLogFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

/**
 * @property string $action
 * @property string|null $event
 * @property string|null $ip_address
 * @property string|null $subject_type
 * @property string|null $description
 */
class ActivityLog extends SpatieActivity
{
    /** @use HasFactory<ActivityLogFactory> */
    use HasFactory, HasUlids;

    private const EVENT_ACTION_PREFIXES = [
        'created' => 'CREATE',
        'updated' => 'UPDATE',
        'deleted' => 'DELETE',
        'restored' => 'RESTORE',
    ];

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
        'attribute_changes',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'causer_id');
    }

    /**
     * Resolve the display action for rows written by the model trait, legacy
     * rows with only an event, and manual rows that already store an action.
     */
    public static function resolveAction(?string $action, ?string $event, ?string $subjectType): string
    {
        if (is_string($action) && $action !== '') {
            return $action;
        }

        if (is_string($event) && $event !== '') {
            $prefix = self::EVENT_ACTION_PREFIXES[$event] ?? strtoupper($event);

            if (is_string($subjectType) && $subjectType !== '') {
                return $prefix.'_'.strtoupper(Str::snake(class_basename($subjectType)));
            }

            return $prefix;
        }

        return 'ACTIVITY';
    }

    public function getActionAttribute(mixed $value): string
    {
        $action = is_string($value) && $value !== '' ? $value : $this->legacyProperty('action');

        if (is_string($action) && $action !== '') {
            return $action;
        }

        return self::resolveAction(
            null,
            $this->stringAttribute('event'),
            $this->stringAttribute('subject_type'),
        );
    }

    public function getIpAddressAttribute(mixed $value): ?string
    {
        $ipAddress = is_string($value) && $value !== '' ? $value : $this->legacyProperty('ip_address');

        return is_string($ipAddress) ? $ipAddress : null;
    }

    private function stringAttribute(string $key): ?string
    {
        $value = $this->getAttributes()[$key] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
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
