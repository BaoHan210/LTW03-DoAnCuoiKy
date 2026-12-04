<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Http\Requests\LuuNhomTuyChonRequest;
use App\Services\TuyChonService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NhomTuyChonController extends Controller
{
    public function __construct(
        protected TuyChonService $tuyChonService
    ) {}

    // 1. Danh sach nhom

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

            'hoat_dong' => [
                'nullable',
                'boolean'
            ],

            'sap_xep' => [
                'nullable',
                'in:id,ten,created_at,mon_count,tuy_chon_count'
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
            'message' => 'Lấy danh sách nhóm thành công.',
            'data' => $this->tuyChonService
                ->danhSachNhom($boLoc)
        ]);
    }

    // 2. Du lieu bieu mau

    public function duLieuBieuMau(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy dữ liệu biểu mẫu thành công.',
            'data' => $this->tuyChonService
                ->duLieuBieuMau()
        ]);
    }

    // 3. Chi tiet nhom

    public function chiTiet(
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết nhóm thành công.',
            'data' => $this->tuyChonService
                ->chiTietNhom($id)
        ]);
    }

    // 4. Them nhom

    public function them(
        LuuNhomTuyChonRequest $request
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Thêm nhóm tùy chọn thành công.',
            'data' => $this->tuyChonService
                ->themNhom($request->validated())
        ], 201);
    }

    // 5. Cap nhat nhom

    public function capNhat(
        LuuNhomTuyChonRequest $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Cập nhật nhóm tùy chọn thành công.',
            'data' => $this->tuyChonService
                ->capNhatNhom(
                    $id,
                    $request->validated()
                )
        ]);
    }

    // 6. Xoa nhom

    public function xoa(int $id): JsonResponse
    {
        $this->tuyChonService->xoaNhom($id);

        return response()->json([
            'success' => true,
            'message' => 'Xóa nhóm tùy chọn thành công.'
        ]);
    }
}
