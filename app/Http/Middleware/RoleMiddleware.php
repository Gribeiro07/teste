<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Verifica se o usuário tem uma das roles permitidas.
     *
     * Uso nas rotas: ->middleware('role:admin,gerente')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Não autenticado.'], 401);
        }

        if (!$user->active) {
            return response()->json(['message' => 'Conta desativada.'], 403);
        }

        // Admin tem acesso total
        if ($user->role->value === 'admin') {
            return $next($request);
        }

        if (!in_array($user->role->value, $roles)) {
            return response()->json([
                'message' => 'Acesso não autorizado para este recurso.',
            ], 403);
        }

        return $next($request);
    }
}
