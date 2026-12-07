<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NhaBepMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $laApi = $request->is('api/bep/*');

        if (!$user) {
            if ($laApi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn chưa đăng nhập.'
                ], 401);
            }

            return redirect('/dang-nhap.html')
                ->header('Cache-Control', 'no-store');
        }

        if (
            $user->trang_thai !== 'hoat_dong'
            || $user->vaiTro?->ma_vai_tro !== 'kitchen'
        ) {
            if ($laApi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền nhà bếp.'
                ], 403);
            }

            abort(403);
        }

        return $next($request)
            ->header('Cache-Control', 'no-store, private');
    }
}