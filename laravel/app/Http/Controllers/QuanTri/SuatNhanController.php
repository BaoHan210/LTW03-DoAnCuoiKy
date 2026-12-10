<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Http\Requests\LuuSuatNhanRequest;
use App\Services\QuanTriSuatNhanService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\TaoSuatNhanHangLoatRequest;

class SuatNhanController extends Controller
{
    public function __construct(
        protected QuanTriSuatNhanService $suatNhanService
    ) {}

    // GET - Danh sach khung gio
    public function danhSach(Request $request): JsonResponse
    {
        $boLoc = $request->validate([
            'ngay_nhan' => [
                'nullable',
                'date_format:Y-m-d'
            ],

            'trang_thai' => [
                'nullable',
                'in:mo,dong,da_day,da_qua'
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

            'message' => 'Lấy danh sách khung giờ thành công.',

            'data' => $this->suatNhanService
                ->danhSach($boLoc)
        ]);
    }

    // GET - Thong ke
    public function thongKe(): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' => 'Lấy thống kê khung giờ thành công.',

            'data' => $this->suatNhanService
                ->thongKe()
        ]);
    }

    // GET - Chi tiet
    public function chiTiet(int $id): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' => 'Lấy chi tiết khung giờ thành công.',

            'data' => $this->suatNhanService
                ->chiTiet($id)
        ]);
    }

    // POST - Tao khung gio
    public function them(
        LuuSuatNhanRequest $request
    ): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' => 'Tạo khung giờ thành công.',

            'data' => $this->suatNhanService
                ->them($request->validated())
        ], 201);
    }


        // HT03 - POST Tao khung gio hang loat
        public function taoHangLoat(
            TaoSuatNhanHangLoatRequest $request
        ): JsonResponse {
            $ketQua = $this->suatNhanService
                ->taoHangLoat($request->validated());

            return response()->json([
                'success' => true,

                'message' =>
                    'Tạo thành công '
                    . $ketQua['so_da_tao']
                    . ' khung giờ, bỏ qua '
                    . $ketQua['so_bo_qua']
                    . ' khung giờ đã tồn tại hoặc chồng lấn.',

                'data' => $ketQua
            ], $ketQua['so_da_tao'] > 0 ? 201 : 200);
        }

    // PUT - Cap nhat khung gio
    public function capNhat(
        LuuSuatNhanRequest $request,
        int $id
    ): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' => 'Cập nhật khung giờ thành công.',

            'data' => $this->suatNhanService
                ->capNhat($id, $request->validated())
        ]);
    }

    // PATCH - Mo hoac dong khung gio
    public function capNhatTrangThai(
        Request $request,
        int $id
    ): JsonResponse
    {
        $duLieu = $request->validate([
            'trang_thai' => [
                'required',
                'in:mo,dong'
            ]
        ]);

        return response()->json([
            'success' => true,

            'message' => 'Cập nhật trạng thái khung giờ thành công.',

            'data' => $this->suatNhanService
                ->capNhatTrangThai(
                    $id,
                    $duLieu['trang_thai']
                )
        ]);
    }
}
