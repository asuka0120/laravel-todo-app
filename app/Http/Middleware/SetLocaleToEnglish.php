<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App; // ★ Appファサードを追加

class SetLocaleToEnglish
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 常にロケールを 'en' に強制設定することで、意図しない自動翻訳を完全に停止させる
        App::setLocale('en');
        return $next($request);
    }
}
