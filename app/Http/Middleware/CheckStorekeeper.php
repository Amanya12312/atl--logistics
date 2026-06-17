<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckStorekeeper
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем что пользователь аутентифицирован
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Проверяем что роль пользователя - кладовщик
        if (Auth::user()->role !== 'storekeeper') {
            abort(403, 'У вас нет доступа. Требуется роль кладовщика.');
        }

        // Проверяем что кладовщик привязан к складу
        if (!Auth::user()->storekeeper || !Auth::user()->storekeeper->warehouse_id) {
            abort(403, 'Вы не привязаны ни к одному складу.');
        }

        return $next($request);
    }
}
