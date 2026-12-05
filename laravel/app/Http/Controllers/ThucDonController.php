<?php

namespace App\Http\Controllers;

use App\Services\ThucDonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ThucDonController extends Controller
{
    public function __construct(
        protected ThucDonService $thucDonService
    ) {}

    // =========================================
    // 1. LAY DANH MUC
    // =========================================

    public function danhMuc(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy danh mục thành công.',
            'data' => $this->thucDonService->danhMuc()
        ]);
    }

    // =========================================
    // 2. LAY DANH SACH MON AN
    // Giu nguyen API cu cua C5
    // =========================================

    public function danhSach(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy thực đơn thành công.',
            'data' => $this->thucDonService->danhSachMon()
        ]);
    }

    // =========================================
    // 3. C6 BO SUNG
    // TIM KIEM, LOC, SAP XEP VA PHAN TRANG
    // =========================================

    public function timKiem(
        Request $request
    ): JsonResponse
    {
        $duLieu = $request->query();

        // 3.1. Chuan hoa so nguyen khong am
        $docSo = static function ($giaTri) {
            if (!is_scalar($giaTri)) {
                return null;
            }

            $ketQua = filter_var(
                $giaTri,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 0
                    ]
                ]
            );

            return $ketQua === false
                ? null
                : $ketQua;
        };

        // 3.2. Chuan hoa tu khoa
        $tuKhoa = $duLieu['tu_khoa'] ?? '';

        if (!is_string($tuKhoa)) {
            $tuKhoa = '';
        }

        $tuKhoa = mb_substr(
            trim($tuKhoa),
            0,
            150
        );

        // 3.3. Kiem tra kieu sap xep
        $sapXep = $duLieu['sap_xep']
            ?? 'mac_dinh';

        $danhSachSapXep = [
            'mac_dinh',
            'gia_tang',
            'gia_giam',
            'ten_az',
            'moi_nhat'
        ];

        if (!in_array(
            $sapXep,
            $danhSachSapXep,
            true
        )) {
            $sapXep = 'mac_dinh';
        }

        // 3.4. Chuan hoa khoang gia
        $giaMin = $docSo(
            $duLieu['gia_min'] ?? null
        );

        $giaMax = $docSo(
            $duLieu['gia_max'] ?? null
        );

        // Kiem tra khoang gia hop le
        if (
            $giaMin !== null &&
            $giaMax !== null &&
            $giaMin > $giaMax
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Khoảng giá không hợp lệ.',
                'errors' => [
                    'gia_max' => [
                        'Giá tối đa phải lớn hơn hoặc bằng giá tối thiểu.'
                    ]
                ]
            ], 422);
        }

        // 3.5. Xay dung bo loc
        $boLoc = [
            'tu_khoa' => $tuKhoa,

            'danh_muc_id' => $docSo(
                $duLieu['danh_muc_id'] ?? null
            ),

            'gia_min' => $giaMin,

            'gia_max' => $giaMax,

            'sap_xep' => $sapXep,

            'trang' => max(
                1,
                $docSo(
                    $duLieu['trang'] ?? null
                ) ?? 1
            ),

            'so_dong' => max(
                1,
                min(
                    50,
                    $docSo(
                        $duLieu['so_dong'] ?? null
                    ) ?? 10
                )
            )
        ];

        // 3.6. Goi Service truy van CSDL
        $ketQua = $this->thucDonService
            ->timKiem($boLoc);

        return response()->json([
            'success' => true,
            'message' => 'Tìm kiếm món ăn thành công.',
            'data' => $ketQua
        ]);
    }

    // =========================================
    // 4. LAY CHI TIET MON AN
    // Giu nguyen chuc nang cua C5
    // =========================================

    public function chiTiet(
        int $id
    ): JsonResponse
    {
        $mon = $this->thucDonService
            ->chiTiet($id);

        if (!$mon) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy món đang kinh doanh.',
                'errors' => (object) []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết món thành công.',
            'data' => $mon
        ]);
    }
}
