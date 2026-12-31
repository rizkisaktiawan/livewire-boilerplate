<?php

namespace App\Actions\ActivityLog;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Writes a manual audit entry for non-model events (auth, exports, imports,
 * permission syncs, bulk actions) using the unified log format.
 */
class RecordActivity
{
    /**
     * @param  array<string, mixed>  $properties
     */
    public function handle(
        string $action,
        string $description,
        ?Model $subject = null,
        array $properties = [],
        Model|int|string|null $causer = null,
    ): ActivityLog {
        $logger = activity()->withProperties($properties);

        if ($subject !== null) {
            $logger->performedOn($subject);
        }

        if ($causer !== null) {
            $logger->causedBy($causer);
        }

        /** @var ActivityLog $activity */
        $activity = $logger
            ->tap(function (Model $activity) use ($action): void {
                $activity->setAttribute('action', $action);
            })
            ->log($description);

        return $activity;
    }
}
