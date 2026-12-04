<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Запрещает браузеру кешировать страницы админки.
 * После "Sign out" кнопка "Назад" не покажет закешированную страницу —
 * браузер запросит её заново и получит редирект на login (сценарий A1c).
 */
class NoCache
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
