<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\MatchGame;
use App\Models\Media;
use App\Models\Player;
use App\Models\Post;
use App\Models\TeamPlayer;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuditLogger
{
    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     */
    public function record(string $event, Model $model, array $before = [], array $after = []): ?AuditLog
    {
        if (! Auth::check()) {
            return null;
        }

        if ($event === 'updated' && $before === [] && $after === []) {
            return null;
        }

        $request = request();

        return AuditLog::query()->create([
            'user_id' => Auth::id(),
            'action' => $this->actionFor($event, $model, $before, $after),
            'auditable_type' => $model->getMorphClass(),
            'auditable_id' => $model->getKey(),
            'changes' => $before === [] && $after === []
                ? null
                : ['before' => $before, 'after' => $after],
            'ip' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
        ]);
    }

    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     */
    private function actionFor(string $event, Model $model, array $before, array $after): string
    {
        if ($event === 'created') {
            return $model instanceof Media ? 'subido' : 'creado';
        }

        if ($event === 'deleted') {
            return 'eliminado';
        }

        if ($model instanceof Post && array_key_exists('is_active', $after)) {
            return $after['is_active'] ? 'publicado' : 'despublicado';
        }

        if ($model instanceof TeamPlayer && array_key_exists('is_active', $after)) {
            return $after['is_active'] ? 'membresía reactivada' : 'membresía dada de baja';
        }

        if ($model instanceof MatchGame && array_key_exists('status', $after)) {
            if ($after['status'] === 'cancelled') {
                return 'cancelado';
            }

            if ($after['status'] === 'played') {
                return 'marcado como jugado';
            }

            if (($before['status'] ?? null) === 'cancelled') {
                return 'reactivado';
            }
        }

        if ($model instanceof Tournament && array_key_exists('is_current', $after)) {
            return $after['is_current'] ? 'marcado como vigente' : 'marcado como histórico';
        }

        if (array_key_exists('is_active', $after)) {
            return $after['is_active'] ? 'reactivado' : 'dado de baja';
        }

        if ($model instanceof Player && array_key_exists('show_name', $after)) {
            return $after['show_name'] ? 'nombre habilitado' : 'nombre ocultado';
        }

        return 'actualizado';
    }
}
