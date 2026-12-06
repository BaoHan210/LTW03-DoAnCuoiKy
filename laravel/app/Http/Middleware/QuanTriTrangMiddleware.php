<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class QuanTriTrangMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        $nguoiDung = $request->user();

        // Chua dang nhap
        if (!$nguoiDung) {
            return redirect('/dang-nhap.html')
                ->header('Cache-Control', 'no-store, private');
        }

        // Kiem tra trang thai va vai tro
        if (
            $nguoiDung->trang_thai !== 'hoat_dong'
            || $nguoiDung->vaiTro?->ma_vai_tro !== 'admin'
        ) {
            abort(403, 'Bạn không có quyền quản trị.');
        }

        // Khong luu trang quan tri vao cache
        $response = $next($request);

        $response->headers->set(
            'Cache-Control',
            'no-store, no-cache, must-revalidate, private'
        );

        return $response;
    }
}