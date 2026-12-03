<?php

namespace App\Http\Controllers;

use App\Services\DonHangService;
use App\Http\Requests\DatHangRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DonHangController extends Controller
{
    public function __construct(
        protected DonHangService $donHangService
    ) {}

    // Tạo đơn hàng
    public function tao(
        DatHangRequest $request
    ): JsonResponse
    {
        $donHang = $this->donHangService->taoDon(
            $request,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Đặt hàng thành công.',
            'data' => $donHang
        ], 201);
    }

    // Xem danh sách đơn hàng
    public function danhSachCuaToi(
        Request $request
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách đơn hàng thành công.',
            'data' => $this->donHangService
                ->danhSachCuaToi($request)
        ]);
    }

    // Xem chi tiết đơn hàng
    public function chiTiet(
        Request $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết đơn hàng thành công.',
            'data' => $this->donHangService
                ->chiTiet($request, $id)
        ]);
    }

    // Xem trạng thái thanh toán
    public function trangThaiThanhToan(
        Request $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy trạng thái thanh toán thành công.',
            'data' => $this->donHangService
                ->trangThaiThanhToan($request, $id)
        ]);
    }

    // Hủy đơn hàng
    public function huy(
        Request $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Hủy đơn hàng thành công.',
            'data' => $this->donHangService
                ->huy($request, $id)
        ]);
    }
}