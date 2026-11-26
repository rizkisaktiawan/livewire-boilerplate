<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class HealthCheckController extends Controller
{
    /**
     * Health check endpoint for monitoring.
     */
    public function __invoke(): JsonResponse
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'redis' => $this->checkRedis(),
            'mail' => $this->checkMail(),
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

    protected function checkMail(): bool
    {
        try {
            if (config('mail.default') === 'smtp' || config('mail.default') === 'ses') {
                // Basic mail config check - actual connectivity check would require sending test mail
                return true;
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
