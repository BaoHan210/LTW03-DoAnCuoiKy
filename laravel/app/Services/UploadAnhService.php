<?php

namespace App\Services;

use App\Models\Mon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use RuntimeException;
use Throwable;

class UploadAnhService
{
    public function capNhatAnh(
        int $monId,
        UploadedFile $anh
    ): array
    {
        $mon = Mon::find($monId);

        if (!$mon) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy món ăn.',
                    'errors' => (object) []
                ], 404)
            );
        }

        // Xác định phần mở rộng từ MIME thực tế
        $duoiFile = match ($anh->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => null
        };

        if (!$duoiFile) {
            throw ValidationException::withMessages([
                'hinh_anh' => [
                    'Định dạng hình ảnh không hợp lệ.'
                ]
            ]);
        }

        // Tạo tên file ngẫu nhiên
        $tenFile = Str::uuid()->toString()
            . '.' . $duoiFile;

        $disk = Storage::disk('local');

        // Lưu ngoài thư mục public
        $duongDan = $disk->putFileAs(
            'mon-an',
            $anh,
            $tenFile
        );

        if (!$duongDan) {
            throw new RuntimeException(
                'Không thể lưu hình ảnh.'
            );
        }

        // Đường dẫn ảnh được cung cấp qua API
        $urlAnh = '/api/anh-mon/' . $tenFile;

        try {
            $mon->hinh_anh = $urlAnh;
            $mon->saveOrFail();

        } catch (Throwable $e) {
            // Xóa file mới nếu cập nhật CSDL thất bại
            $disk->delete($duongDan);

            throw $e;
        }

        return [
            'mon_id' => $mon->id,
            'ten' => $mon->ten,
            'hinh_anh' => $mon->hinh_anh
        ];
    }
}