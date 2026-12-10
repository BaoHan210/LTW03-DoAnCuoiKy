<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Models\NguoiDung;
use App\Http\Requests\DangKyRequest;
use App\Http\Requests\DangNhapRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\DoiMatKhauRequest;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // Đăng ký
    public function dangKy(
        DangKyRequest $request
    ): JsonResponse
    {
        $nguoiDung = $this->authService->dangKy(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Đăng ký tài khoản thành công.',
            'data' => $this->duLieuNguoiDung($nguoiDung)
        ], 201);
    }

    // Đăng nhập
    public function dangNhap(
        DangNhapRequest $request
    ): JsonResponse
    {
        $nguoiDung = $this->authService->dangNhap(
            $request->validated(),
            $request
        );

        if (!$nguoiDung) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Email hoặc mật khẩu không chính xác, hoặc tài khoản không hoạt động.',
                'errors' => (object) []
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đăng nhập thành công.',
            'data' => $this->duLieuNguoiDung($nguoiDung)
        ], 200);
    }


        // HT03 - Doi mat khau ca nhan
        public function doiMatKhau(
            DoiMatKhauRequest $request
        ): JsonResponse {
            $this->authService->doiMatKhau(
                $request->validated(),
                $request
            );

            return response()->json([
                'success' => true,

                'message' =>
                    'Đổi mật khẩu thành công. Vui lòng đăng nhập lại.',

                'data' => (object) []
            ], 200);
        }

    // Đăng xuất
    public function dangXuat(
        Request $request
    ): JsonResponse
    {
        $this->authService->dangXuat($request);

        return response()->json([
            'success' => true,
            'message' => 'Đăng xuất thành công.',
            'data' => (object) []
        ], 200);
    }

    // Lấy thông tin người dùng hiện tại
    public function nguoiDung(
        Request $request
    ): JsonResponse
    {
        $nguoiDung = $this->authService
            ->nguoiDungHienTai($request);

        if (!$nguoiDung) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn chưa đăng nhập.',
                'errors' => (object) []
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' =>
                'Lấy thông tin người dùng thành công.',
            'data' => $this->duLieuNguoiDung($nguoiDung)
        ], 200);
    }

    // Chuẩn hóa dữ liệu trả về
    private function duLieuNguoiDung(
        NguoiDung $nguoiDung
    ): array
    {
        return [
            'id' => $nguoiDung->id,
            'ho_ten' => $nguoiDung->ho_ten,
            'email' => $nguoiDung->email,
            'so_dien_thoai' => $nguoiDung->so_dien_thoai,
            'vai_tro' => $nguoiDung->vaiTro?->ma_vai_tro,
            'trang_thai' => $nguoiDung->trang_thai
        ];
    }
}