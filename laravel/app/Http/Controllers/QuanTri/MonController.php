<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Http\Requests\LuuMonRequest;
use App\Services\MonService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class MonController extends Controller
{
    public function __construct(
        protected MonService $monService
    ) {}

    // 1. Danh sach mon an

    public function danhSach(Request $request): JsonResponse
    {
        $boLoc = $request->validate([
            'tu_khoa' => [
                'nullable',
                'string',
                'max:150'
            ],

            'danh_muc_id' => [
                'nullable',
                'integer',
                'exists:danh_muc,id'
            ],

            'tinh_trang' => [
                'nullable',
                'in:dang_kinh_doanh,tam_het,ngung_kinh_doanh'
            ],

            'gia_tu' => [
                'nullable',
                'integer',
                'min:0',
                'max:100000000'
            ],

            'gia_den' => [
                'nullable',
                'integer',
                'min:0',
                'max:100000000'
            ],

            'sap_xep' => [
                'nullable',
                'in:id,ma_mon,ten,gia,created_at'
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

        if (
            isset($boLoc['gia_tu'], $boLoc['gia_den'])
            && $boLoc['gia_tu'] > $boLoc['gia_den']
        ) {
            throw ValidationException::withMessages([
                'gia_den' => [
                    'Giá tối đa phải lớn hơn hoặc bằng giá tối thiểu.'
                ]
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách món ăn thành công.',
            'data' => $this->monService
                ->danhSach($boLoc)
        ]);
    }

    // 2. Du lieu danh muc va nhom tuy chon

    public function duLieuBieuMau(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy dữ liệu biểu mẫu thành công.',
            'data' => $this->monService
                ->duLieuBieuMau()
        ]);
    }

    // 3. Xem chi tiet

    public function chiTiet(int $id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết món ăn thành công.',
            'data' => $this->monService
                ->chiTiet($id)
        ]);
    }

    // 4. Them mon an

    public function them(
        LuuMonRequest $request
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Thêm món ăn thành công.',
            'data' => $this->monService
                ->them($request->validated())
        ], 201);
    }

    // 5. Cap nhat mon an

    public function capNhat(
        LuuMonRequest $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Cập nhật món ăn thành công.',
            'data' => $this->monService
                ->capNhat(
                    $id,
                    $request->validated()
                )
        ]);
    }

    // 6. Xoa mon an

    public function xoa(int $id): JsonResponse
    {
        $this->monService->xoa($id);

        return response()->json([
            'success' => true,
            'message' => 'Xóa món ăn thành công.'
        ]);
    }
}
