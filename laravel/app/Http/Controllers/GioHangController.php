<?php

namespace App\Http\Controllers;

use App\Services\GioHangService;
use App\Http\Requests\ThemGioHangRequest;
use App\Http\Requests\CapNhatGioHangRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GioHangController extends Controller
{
    public function __construct(
        protected GioHangService $gioHangService
    ) {}

    public function xem(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy giỏ hàng thành công.',
            'data' => $this->gioHangService->xem($request)
        ]);
    }

    public function them(
        ThemGioHangRequest $request
    ): JsonResponse
    {
        $gioHang = $this->gioHangService->them(
            $request,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Thêm món vào giỏ hàng thành công.',
            'data' => $gioHang
        ], 201);
    }

    public function capNhat(
        CapNhatGioHangRequest $request,
        string $id
    ): JsonResponse
    {
        $gioHang = $this->gioHangService->capNhat(
            $request,
            $id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật giỏ hàng thành công.',
            'data' => $gioHang
        ]);
    }

    public function xoa(
        Request $request,
        string $id
    ): JsonResponse
    {
        $gioHang = $this->gioHangService->xoa(
            $request,
            $id
        );

        return response()->json([
            'success' => true,
            'message' => 'Xóa món khỏi giỏ hàng thành công.',
            'data' => $gioHang
        ]);
    }
}