<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  public function handle(Request $request, Closure $next): Response
{
    // Kiểm tra xem người dùng đã đăng nhập VÀ có is_admin == 1 không
    if (Auth::check() && Auth::user()->is_admin == 1) {
        // Nếu đúng, cho họ đi tiếp
        return $next($request);
    }

    // Nếu không phải admin, đá họ về trang dashboard (của khách)
    return redirect('/dashboard');
}
}
