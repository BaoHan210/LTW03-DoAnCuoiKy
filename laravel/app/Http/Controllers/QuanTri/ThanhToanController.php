<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Services\QuanTriThanhToanService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ThanhToanController extends Controller
{
    public function __construct(
        protected QuanTriThanhToanService $thanhToanService
    ) {}

    // GET - Danh sach giao dich
    public function danhSach(Request $request): JsonResponse
    {
        $boLoc = $request->validate([
            'tu_khoa' => [
                'nullable',
                'string',
                'max:150'
            ],

            'cong_thanh_toan' => [
                'nullable',
                'in:tien_mat,momo'
            ],

            'trang_thai' => [
                'nullable',
                'in:thanh_cong,cho_thanh_toan'
            ],

            'ngay_giao_dich' => [
                'nullable',
                'date_format:Y-m-d'
            ],

            'moi_trang' => [
                'nullable',
                'integer',
                'min:1',
                'max:100'
            ],

            'page' => [
                'nullable',
                'integer',
                'min:1'
            ]
        ]);

        return response()->json([
            'success' => true,

            'message' =>
                'Lấy danh sách giao dịch thành công.',

            'data' => $this->thanhToanService
                ->danhSach($boLoc)
        ]);
    }

    // GET - Thong ke thanh toan
    public function thongKe(): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' =>
                'Lấy thống kê thanh toán thành công.',

            'data' => $this->thanhToanService
                ->thongKe()
        ]);
    }

    // GET - Chi tiet giao dich
    public function chiTiet(int $id): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' =>
                'Lấy chi tiết giao dịch thành công.',

            'data' => $this->thanhToanService
                ->chiTiet($id)
        ]);
    }
}