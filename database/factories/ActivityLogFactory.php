<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    protected $model = ActivityLog::class;

    public function definition(): array
    {
        return [
            'description' => fake()->sentence(),
            'action' => fake()->randomElement(['LOGIN', 'LOGOUT', 'CREATE', 'UPDATE', 'DELETE']),
            'ip_address' => fake()->ipv4(),
            'causer_type' => User::class,
            'causer_id' => User::factory(),
        ];
    }
}
