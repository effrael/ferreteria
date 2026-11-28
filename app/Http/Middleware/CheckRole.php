<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Tenía sesión abierta, pero su cuenta o su negocio fueron desactivados:
        // se cierra la sesión y vuelve al login con el motivo.
        if ($user && ($motivo = $user->motivoSinAcceso()) && ! $request->expectsJson()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => $motivo]);
        }

        // Sin acceso al panel = cliente o cuenta desactivada; o un rol sin permiso para esta sección.
        if (! $user || ! $user->tieneAccesoAlPanel() || ! in_array($user->role, $roles, true)) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}