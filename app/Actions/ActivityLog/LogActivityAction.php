<?php

namespace App\Actions\ActivityLog;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Actions\LogActivityAction as BaseLogActivityAction;

/**
 * Fills the app-specific columns on every activity row, whether it comes from
 * the LogsActivity trait or from a manual activity() call.
 */
class LogActivityAction extends BaseLogActivityAction
{
    protected function beforeActivityLogged(Model $activity): void
    {
        parent::beforeActivityLogged($activity);

        $currentAction = $activity->getAttributes()['action'] ?? null;

        if (! is_string($currentAction) || $currentAction === '') {
            $activity->setAttribute('action', ActivityLog::resolveAction(
                null,
                $this->stringAttribute($activity, 'event'),
                $this->stringAttribute($activity, 'subject_type'),
            ));
        }

        $currentIp = $activity->getAttributes()['ip_address'] ?? null;

        if (! is_string($currentIp) || $currentIp === '') {
            $activity->setAttribute('ip_address', request()->ip());
        }
    }

    private function stringAttribute(Model $activity, string $key): ?string
    {
        $value = $activity->getAttributes()[$key] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }
}
