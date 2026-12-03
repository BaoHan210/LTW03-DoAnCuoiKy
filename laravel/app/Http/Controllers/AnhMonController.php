<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadAnhRequest;
use App\Services\UploadAnhService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AnhMonController extends Controller
{
    public function __construct(
        protected UploadAnhService $uploadAnhService
    ) {}

    // Quản trị viên cập nhật ảnh món ăn
    public function capNhat(
        UploadAnhRequest $request,
        int $id
    ): JsonResponse
    {
        $ketQua = $this->uploadAnhService
            ->capNhatAnh(
                $id,
                $request->file('hinh_anh')
            );

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật hình ảnh thành công.',
            'data' => $ketQua
        ], 200);
    }

    // Hiển thị hình ảnh món ăn
    public function hienThi(string $ten): Response
    {
        // Chỉ chấp nhận tên UUID và định dạng cho phép
        if (!preg_match(
            '/\A[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}\.(jpg|png|webp)\z/',
            $ten
        )) {
            abort(404);
        }

        $duongDan = 'mon-an/' . $ten;

        $disk = Storage::disk('local');

        if (!$disk->exists($duongDan)) {
            abort(404);
        }

        $mime = match (
            pathinfo($ten, PATHINFO_EXTENSION)
        ) {
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        };

        return response()->file(
            $disk->path($duongDan),
            [
                'Content-Type' => $mime,
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' =>
                    "default-src 'none'; sandbox"
            ]
        );
    }
}