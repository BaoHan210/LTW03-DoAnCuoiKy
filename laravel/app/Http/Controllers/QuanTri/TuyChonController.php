<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Http\Requests\LuuTuyChonRequest;
use App\Services\TuyChonService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TuyChonController extends Controller
{
    public function __construct(
        protected TuyChonService $tuyChonService
    ) {}

    // 1. Danh sach lua chon

    public function danhSach(
        Request $request
    ): JsonResponse
    {
        $boLoc = $request->validate([
            'tu_khoa' => [
                'nullable',
                'string',
                'max:150'
            ],

            'nhom_tuy_chon_id' => [
                'nullable',
                'integer',
                'exists:nhom_tuy_chon,id'
            ],

            'hoat_dong' => [
                'nullable',
                'boolean'
            ],

            'sap_xep' => [
                'nullable',
                'in:id,ten,gia_them,thu_tu,created_at'
            ],

            'huong' => [
                'nullable',
                'in:asc,desc'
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
            'message' => 'Lấy danh sách lựa chọn thành công.',
            'data' => $this->tuyChonService
                ->danhSachTuyChon($boLoc)
        ]);
    }

    // 2. Xem chi tiet

    public function chiTiet(int $id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết lựa chọn thành công.',
            'data' => $this->tuyChonService
                ->chiTietTuyChon($id)
        ]);
    }

    // 3. Them lua chon

    public function them(
        LuuTuyChonRequest $request
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Thêm lựa chọn thành công.',
            'data' => $this->tuyChonService
                ->themTuyChon($request->validated())
        ], 201);
    }

    // 4. Cap nhat lua chon

    public function capNhat(
        LuuTuyChonRequest $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Cập nhật lựa chọn thành công.',
            'data' => $this->tuyChonService
                ->capNhatTuyChon(
                    $id,
                    $request->validated()
                )
        ]);
    }

    // 5. Xoa lua chon

    public function xoa(int $id): JsonResponse
    {
        $this->tuyChonService->xoaTuyChon($id);

        return response()->json([
            'success' => true,
            'message' => 'Xóa lựa chọn thành công.'
        ]);
    }
}
