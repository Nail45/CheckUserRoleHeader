<?php

namespace App\Http\Middleware;

use Illuminate\Support\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRoleHeader
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $role = $request->header('X-User-Role');

        // Объединенная проверка роли
        if (!in_array($role, ['admin', 'user'], true)) {
            return response('Forbidden', 403);
        }

        // Админы проходят сразу
        if ($role === 'admin') {
            return $next($request);
        }

        // Для user проверяем время одним условием
        $now = now();

        $isWorkingHours = $now->isWeekday() &&
            $now->between(
                $now->copy()->setTime(9, 0),
                $now->copy()->setTime(18, 0)
            );

        return $isWorkingHours
            ? $next($request)
            : response('Forbidden', 403);
    }
}
