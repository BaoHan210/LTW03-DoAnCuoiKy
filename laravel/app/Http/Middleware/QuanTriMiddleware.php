<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class QuanTriMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        $nguoiDung = $request->user();

        if (!$nguoiDung) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn chưa đăng nhập.',
                'errors' => (object) []
            ], 401);
        }

        if (
            $nguoiDung->trang_thai !== 'hoat_dong'
            || $nguoiDung->vaiTro?->ma_vai_tro !== 'admin'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền quản trị.',
                'errors' => (object) []
            ], 403);
        }

        return $next($request);
    }
}