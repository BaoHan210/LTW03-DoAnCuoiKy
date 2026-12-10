<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class KiemTraPhienMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (!$user || !$request->hasSession()) {
            return $next($request);
        }

        $version = $request->session()->get(
            'phien_ban_phien'
        );

        $valid = $user->trang_thai === 'hoat_dong'
            && is_string($version)
            && $version !== ''
            && hash_equals(
                (string) $user->phien_ban_phien,
                $version
            );

        if (!$valid) {
            $userId = $user->id;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Log::channel('bao_mat')->warning(
                'phien_khong_hop_le',
                ['nguoi_dung_id' => $userId]
            );

            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Phien dang nhap da het hieu luc.',
                    'errors' => (object) []
                ], 401)->header(
                    'Cache-Control',
                    'no-store, private'
                );
            }

            return redirect('/dang-nhap.html', 303)
                ->with(
                    'thong_bao',
                    'Vui long dang nhap lai.'
                )
                ->header(
                    'Cache-Control',
                    'no-store, private'
                );
        }

        return $next($request);
    }
}
