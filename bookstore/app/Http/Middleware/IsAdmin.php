<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
    {
        // Если пользователь авторизован И у него есть права админа
        if (auth()->check() && auth()->user()->isAdmin()) {
            return $next($request);
        }

        // Иначе выдаем ошибку 403 (Доступ запрещен)
        abort(403, 'У вас нет прав администратора.');
    }
}
