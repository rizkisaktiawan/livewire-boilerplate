<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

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
        ];

        $isHealthy = ! in_array(false, $checks, true);

        return response()->json([
            'status' => $isHealthy ? 'healthy' : 'unhealthy',
            'timestamp' => now()->toISOString(),
            'checks' => $checks,
        ], $isHealthy ? 200 : 503);
    }

    protected function checkDatabase(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        } catch (\Exception $e) {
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
        } catch (\Exception $e) {
            return false;
        }
    }
}
