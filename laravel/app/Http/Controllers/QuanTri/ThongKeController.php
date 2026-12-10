<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Services\QuanTriThongKeService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class ThongKeController extends Controller
{
    public function __construct(
        protected QuanTriThongKeService $thongKeService
    ) {}

    // GET - Dashboard
    public function dashboard(): JsonResponse
    {
        return response()->json([
            'success' => true,

            'message' =>
                'Lấy dữ liệu tổng quan thành công.',

            'data' =>
                $this->thongKeService->dashboard()
        ]);
    }

    // GET - Bao cao theo khoang thoi gian
    public function baoCao(
        Request $request
    ): JsonResponse {
        $duLieu = $request->validate([
            'tu_ngay' => [
                'nullable',
                'required_with:den_ngay',
                'date_format:Y-m-d'
            ],

            'den_ngay' => [
                'nullable',
                'required_with:tu_ngay',
                'date_format:Y-m-d',
                'after_or_equal:tu_ngay'
            ]
        ]);

        // Mac dinh 7 ngay gan nhat, gom hom nay
        $denNgay = $duLieu['den_ngay']
            ?? now('Asia/Ho_Chi_Minh')
                ->toDateString();

        $tuNgay = $duLieu['tu_ngay']
            ?? Carbon::parse(
                $denNgay,
                'Asia/Ho_Chi_Minh'
            )
                ->subDays(6)
                ->toDateString();

        $batDau = Carbon::parse(
            $tuNgay,
            'Asia/Ho_Chi_Minh'
        );

        $ketThuc = Carbon::parse(
            $denNgay,
            'Asia/Ho_Chi_Minh'
        );

        if ($batDau->gt($ketThuc)) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Ngày bắt đầu không được sau ngày kết thúc.',

                'errors' => [
                    'den_ngay' => [
                        'Khoảng thời gian không hợp lệ.'
                    ]
                ]
            ], 422);
        }

        // Gioi han toi da 366 ngay bao gom hai dau moc
        if ($batDau->diffInDays($ketThuc) > 365) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Khoảng thời gian thống kê tối đa 366 ngày.',

                'errors' => [
                    'den_ngay' => [
                        'Vui lòng chọn khoảng thời gian ngắn hơn.'
                    ]
                ]
            ], 422);
        }

        return response()->json([
            'success' => true,

            'message' =>
                'Lấy báo cáo thống kê thành công.',

            'data' =>
                $this->thongKeService->baoCao(
                    $tuNgay,
                    $denNgay
                )
        ]);
    }
}
