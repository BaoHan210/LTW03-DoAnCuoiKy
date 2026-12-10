<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KhachHangTrangMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            return redirect('/dang-nhap.html', 303)
                ->with('thong_bao', 'Vui lòng đăng nhập để đặt món.')
                ->header('Cache-Control', 'no-store, private');
        }
        abort_unless($user->trang_thai === 'hoat_dong'
            && $user->vaiTro?->ma_vai_tro === 'customer', 403);
        return $next($request)->header('Cache-Control', 'no-store, private');
    }
}
