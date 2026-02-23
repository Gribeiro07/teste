<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditMiddleware
{
    /**
     * Registra ações de escrita (POST, PUT, PATCH, DELETE) no log de auditoria.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $this->logAction($request, $response);
        }

        return $response;
    }

    private function logAction(Request $request, Response $response): void
    {
        if ($response->getStatusCode() >= 400) {
            return;
        }

        $user = $request->user();
        if (!$user) {
            return;
        }

        $action = match ($request->method()) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => $request->method(),
        };

        // Extrai o recurso da rota (ex: api/products/5 -> products)
        $segments = $request->segments();
        $tableName = $segments[1] ?? 'unknown';
        $recordId = isset($segments[2]) && is_numeric($segments[2]) ? (int) $segments[2] : null;

        AuditLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'old_values' => null,
            'new_values' => $this->sanitizeInput($request->all()),
            'ip_address' => $request->ip(),
        ]);
    }

    /**
     * Remove campos sensíveis antes de logar.
     */
    private function sanitizeInput(array $data): array
    {
        $sensitiveFields = ['password', 'password_confirmation', 'token', 'secret'];

        foreach ($sensitiveFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '***';
            }
        }

        return $data;
    }
}
