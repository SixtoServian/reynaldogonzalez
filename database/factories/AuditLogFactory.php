<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'action' => 'actualizado',
            'auditable_type' => Activity::class,
            'auditable_id' => 1,
            'changes' => ['before' => [], 'after' => []],
            'ip' => '127.0.0.1',
            'user_agent' => 'Test Agent',
        ];
    }
}
