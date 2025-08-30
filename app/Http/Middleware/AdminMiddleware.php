<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        // ユーザーがログインしている かつ 管理者ユーザー以外 の場合
        if (Auth::check() && Auth::user()->role !== 'admin') {
            abort(403, 'アクセスを拒否されました。');
        }

        return $next($request);
    }
}
