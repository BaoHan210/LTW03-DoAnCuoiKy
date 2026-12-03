<?php

namespace App\Http\Controllers;

use App\Services\ThucDonService;
use Illuminate\Http\JsonResponse;

class ThucDonController extends Controller
{
    public function __construct(
        protected ThucDonService $thucDonService
    ) {}

    public function danhMuc(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy danh mục thành công.',
            'data' => $this->thucDonService->danhMuc()
        ]);
    }

    public function danhSach(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy thực đơn thành công.',
            'data' => $this->thucDonService->danhSachMon()
        ]);
    }

    public function chiTiet(int $id): JsonResponse
    {
        $mon = $this->thucDonService->chiTiet($id);

        if (!$mon) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy món đang kinh doanh.',
                'errors' => (object) []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết món thành công.',
            'data' => $mon
        ]);
    }
}