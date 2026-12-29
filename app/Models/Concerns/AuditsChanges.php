<?php

namespace App\Models\Concerns;

use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Model;

trait AuditsChanges
{
    public static function bootAuditsChanges(): void
    {
        static::created(function (Model $model): void {
            app(AuditLogger::class)->record(
                'created',
                $model,
                [],
                $model->auditSnapshot($model->getAttributes()),
            );
        });

        static::updated(function (Model $model): void {
            $before = [];
            $after = [];

            foreach ($model->getChanges() as $key => $value) {
                if (in_array($key, $model->auditExcludedAttributes(), true)) {
                    continue;
                }

                $before[$key] = $model->getOriginal($key);
                $after[$key] = $model->getAttribute($key);
            }

            app(AuditLogger::class)->record('updated', $model, $before, $after);
        });

        static::deleted(function (Model $model): void {
            app(AuditLogger::class)->record(
                'deleted',
                $model,
                $model->auditSnapshot($model->getOriginal()),
                [],
            );
        });
    }

    /**
     * @return array<int, string>
     */
    public function auditExcludedAttributes(): array
    {
        return [
            'id',
            'created_at',
            'updated_at',
            'created_by',
            'updated_by',
            'uploaded_by',
            'password',
            'remember_token',
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function auditSnapshot(array $attributes): array
    {
        return array_diff_key($attributes, array_flip($this->auditExcludedAttributes()));
    }
}
