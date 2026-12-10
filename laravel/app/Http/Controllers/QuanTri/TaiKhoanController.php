<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Http\Requests\LuuTaiKhoanRequest;
use App\Services\TaiKhoanService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaiKhoanController extends Controller
{
    public function __construct(
        protected TaiKhoanService $taiKhoanService
    ) {}

    // GET - Danh sach tai khoan
    public function danhSach(Request $request): JsonResponse
    {
        $boLoc = $request->validate([
            'tu_khoa' => ['nullable', 'string', 'max:150'],
            'vai_tro' => ['nullable', 'in:customer,kitchen,admin'],
            'trang_thai' => ['nullable', 'in:hoat_dong,bi_khoa'],
            'moi_trang' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách tài khoản thành công.',
            'data' => $this->taiKhoanService->danhSach($boLoc)
        ]);
    }

    // GET - Thong ke tai khoan
    public function thongKe(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy thống kê tài khoản thành công.',
            'data' => $this->taiKhoanService->thongKe()
        ]);
    }

    // GET - Chi tiet tai khoan
    public function chiTiet(int $id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin tài khoản thành công.',
            'data' => $this->taiKhoanService->chiTiet($id)
        ]);
    }

    // POST - Tao tai khoan
    public function them(
        LuuTaiKhoanRequest $request
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Tạo tài khoản thành công.',
            'data' => $this->taiKhoanService->them(
                $request->validated()
            )
        ], 201);
    }

    // PUT - Cap nhat tai khoan
    public function capNhat(
        LuuTaiKhoanRequest $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Cập nhật tài khoản thành công.',
            'data' => $this->taiKhoanService->capNhat(
                $id,
                $request->validated(),
                (int) $request->user()->id
            )
        ]);
    }

    // PATCH - Khoa hoac mo khoa
    public function capNhatTrangThai(
        Request $request,
        int $id
    ): JsonResponse
    {
        $duLieu = $request->validate([
            'trang_thai' => [
                'required',
                'in:hoat_dong,bi_khoa'
            ]
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái tài khoản thành công.',
            'data' => $this->taiKhoanService->capNhatTrangThai(
                $id,
                $duLieu['trang_thai'],
                (int) $request->user()->id
            )
        ]);
    }
}