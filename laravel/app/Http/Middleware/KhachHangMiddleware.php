<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KhachHangMiddleware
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
                'message' => 'Bạn cần đăng nhập để đặt hàng.',
                'errors' => (object) []
            ], 401);
        }

        if ($nguoiDung->trang_thai !== 'hoat_dong') {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản không hoạt động.',
                'errors' => (object) []
            ], 403);
        }

        if ($nguoiDung->vaiTro?->ma_vai_tro !== 'customer') {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền đặt hàng.',
                'errors' => (object) []
            ], 403);
        }

        return $next($request);
    }
}