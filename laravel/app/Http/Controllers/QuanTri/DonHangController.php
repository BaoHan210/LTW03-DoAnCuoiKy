<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Services\QuanTriDonHangService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DonHangController extends Controller
{
    public function __construct(
        protected QuanTriDonHangService $donHangService
    ) {}

    // GET - Danh sach don hang
    public function danhSach(Request $request): JsonResponse
    {
        $boLoc = $request->validate([
            'tu_khoa' => [
                'nullable',
                'string',
                'max:150'
            ],

            'trang_thai' => [
                'nullable',
                'in:moi,dang_lam,san_sang,da_nhan,da_huy'
            ],

            'trang_thai_thanh_toan' => [
                'nullable',
                'in:chua_thanh_toan,da_thanh_toan'
            ],

            'hinh_thuc_nhan' => [
                'nullable',
                'in:tai_quay,giao_tan_noi'
            ],

            'ngay_dat' => [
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

            'message' => 'Lấy danh sách đơn hàng thành công.',

            'data' => $this->donHangService
                ->danhSach($boLoc)
        ]);
    }

    // GET - Thong ke don hang
    public function thongKe(): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' => 'Lấy thống kê đơn hàng thành công.',

            'data' => $this->donHangService
                ->thongKe()
        ]);
    }

    // GET - Chi tiet don hang
    public function chiTiet(int $id): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' => 'Lấy chi tiết đơn hàng thành công.',

            'data' => $this->donHangService
                ->chiTiet($id)
        ]);
    }
}