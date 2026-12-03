<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\BackupDestination\BackupDestination;
use Throwable;

class HealthCheckController extends Controller
{
    /**
     * Readiness probe.
     *
     * Reports whether the dependencies required to serve traffic are reachable.
     * Liveness is covered by the framework's `/up` endpoint, which never touches
     * the database or any external service, and mail is deliberately not probed
     * here: opening an SMTP connection on every probe is slow and flaky.
     */
    public function __invoke(): JsonResponse
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'redis' => $this->checkRedis(),
            'queue' => $this->checkQueue(),
            'storage' => $this->checkStorage(),
            'last_backup' => $this->lastBackupDate(),
        ];

        $isHealthy = ! in_array(false, $checks, true);

        return response()->json([
            'status' => $isHealthy ? 'healthy' : 'unhealthy',
            'version' => config('app.version', '1.0.0'),
            'timestamp' => now()->toISOString(),
            'checks' => $checks,
        ], $isHealthy ? 200 : 503);
    }

    protected function checkDatabase(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    protected function checkRedis(): bool
    {
        try {
            if (config('cache.default') === 'redis') {
                Redis::connection()->ping();

                return true;
            }

            // Skip Redis check if not using Redis
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * The database queue is the only queued driver that needs a reachable
     * connection; "sync" runs jobs inline and always succeeds.
     */
    protected function checkQueue(): bool
    {
        if (config('queue.default') !== 'database') {
            return true;
        }

        try {
            DB::connection()->table('jobs')->count();

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    protected function checkStorage(): bool
    {
        try {
            return Storage::disk(config('filesystems.default'))->exists('.');
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Date of the newest backup on the configured backup disk, or null when
     * no backup has been taken yet.
     */
    protected function lastBackupDate(): ?string
    {
        try {
            $destination = BackupDestination::create(
                (string) config('backup.monitor_backups.0.disks.0', 'local'),
                (string) config('backup.monitor_backups.0.name', 'laravel-backup'),
            );

            return $destination->newestBackup()?->date()->toISOString();
        } catch (Throwable) {
            return null;
        }
    }
}
