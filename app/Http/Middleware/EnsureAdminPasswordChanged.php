<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminPasswordChanged
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->must_change_password && ! $request->routeIs('admin.password.*')) {
            return redirect()
                ->route('admin.password.edit')
                ->with('status', 'Por seguridad, cambiá la contraseña inicial antes de continuar.');
        }

        return $next($request);
    }
}
