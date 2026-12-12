<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BaoMatHeaderMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        $response = $next($request);
        $status = $response->getStatusCode();

if (
    $status === 403
    || ($status === 401 && !$request->is('api/dang-nhap'))
    || (
        $status === 302
        && !$request->user()
        && ($request->is('quan-tri') || $request->is('quan-tri/*'))
    )
) {
    Log::channel('bao_mat')->warning('cam_truy_cap', [
        'ip' => $request->ip(),
        'phuong_thuc' => $request->method(),
        'duong_dan' => $request->path(),
        'status' => $status,
    ]);
}

if ($status === 419) {
    Log::channel('bao_mat')->warning('csrf_sai', [
        'ip' => $request->ip(),
        'phuong_thuc' => $request->method(),
        'duong_dan' => $request->path(),
    ]);
}

        $headers = $response->headers;

        // Chống suy đoán kiểu nội dung
        $headers->set(
            'X-Content-Type-Options',
            'nosniff'
        );

        // Chống Clickjacking
        $headers->set(
            'X-Frame-Options',
            'DENY'
        );

        // Hạn chế tiết lộ URL
        $headers->set(
            'Referrer-Policy',
            'strict-origin-when-cross-origin'
        );

        // Hạn chế quyền sử dụng thiết bị
        $choPhepCamera = $status === 200
            && $request->is('bep.html')
            && $request->user()?->trang_thai === 'hoat_dong'
            && $request->user()?->vaiTro?->ma_vai_tro === 'kitchen';
        $headers->set(
            'Permissions-Policy',
            ($choPhepCamera ? 'camera=(self)' : 'camera=()')
                . ', microphone=(), geolocation=()'
        );

        // Chính sách nguồn tài nguyên
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self'",
            "style-src 'self'",
            "img-src 'self' data: blob:",
            "font-src 'self'",
            "connect-src 'self' https://api.open-meteo.com https://jsonplaceholder.typicode.com",
            "frame-src https://www.youtube.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'"
        ]);

        // Ap dung chinh sach CSP chinh thuc
        if (!$headers->has('Content-Security-Policy')) {
            $headers->set(
                'Content-Security-Policy',
                $csp
            );
        }

        $headers->remove('X-Powered-By');

        // Chỉ bật HSTS khi sử dụng HTTPS
        if ($request->isSecure()) {
            $headers->set(
                'Strict-Transport-Security',
                'max-age=31536000'
            );
        }

        return $response;
    }
}