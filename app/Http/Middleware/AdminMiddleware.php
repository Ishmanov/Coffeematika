<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем, авторизован ли пользователь и является ли он админом
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Если нет — отправляем на главную с ошибкой или 403
        return redirect('/')->with('error', 'У вас нет прав доступа к этой странице.');
    }
}
