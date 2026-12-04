<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Http\Requests\LuuDanhMucRequest;
use App\Services\DanhMucService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DanhMucController extends Controller
{
    public function __construct(
        protected DanhMucService $danhMucService
    ) {}

    // GET: Danh sach danh muc
    public function danhSach(Request $request): JsonResponse
    {
        $boLoc = $request->validate([
            'tu_khoa' => [
                'nullable',
                'string',
                'max:100'
            ],
            'hoat_dong' => [
                'nullable',
                'boolean'
            ],
            'sap_xep' => [
                'nullable',
                'in:id,ten,thu_tu,created_at,mon_count'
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
            'message' => 'Lấy danh sách danh mục thành công.',
            'data' => $this->danhMucService
                ->danhSach($boLoc)
        ]);
    }

    // GET: Chi tiet danh muc
    public function chiTiet(int $id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết danh mục thành công.',
            'data' => $this->danhMucService
                ->chiTiet($id)
        ]);
    }

    // POST: Them danh muc
    public function them(
        LuuDanhMucRequest $request
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Thêm danh mục thành công.',
            'data' => $this->danhMucService
                ->them($request->validated())
        ], 201);
    }

    // PUT: Cap nhat danh muc
    public function capNhat(
        LuuDanhMucRequest $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Cập nhật danh mục thành công.',
            'data' => $this->danhMucService
                ->capNhat($id, $request->validated())
        ]);
    }

    // DELETE: Xoa danh muc
    public function xoa(int $id): JsonResponse
    {
        $this->danhMucService->xoa($id);

        return response()->json([
            'success' => true,
            'message' => 'Xóa danh mục thành công.'
        ]);
    }
}
