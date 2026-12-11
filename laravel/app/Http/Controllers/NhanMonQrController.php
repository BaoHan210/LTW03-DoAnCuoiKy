<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Services\MaNhanMonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NhanMonQrController extends Controller
{
    private function baoLoi(string $message, int $status = 422)
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $status)->header('Cache-Control', 'no-store, private');
    }

    private function layIdTuMa(string $ma): ?string
    {
        if (!preg_match(
            '/\ACB1\.([1-9][0-9]{0,18})\.[a-f0-9]{64}\z/',
            $ma,
            $ketQua
        )) {
            return null;
        }

        return $ketQua[1];
    }

    public function traCuu(
        Request $request,
        MaNhanMonService $service
    ) {
        $duLieu = $request->validate([
            'ma_qr' => ['required', 'string', 'max:100']
        ]);

        $ma = $duLieu['ma_qr'];
        $id = $this->layIdTuMa($ma);

        if ($id === null) {
            return $this->baoLoi('Mã QR không hợp lệ.');
        }

        $don = DonHang::find($id);

        if (!$don || !$service->xacMinhMa($ma, $don)) {
            return $this->baoLoi('Mã QR không hợp lệ.');
        }

        if (
            $don->hinh_thuc_nhan !== 'tai_quay'
            || $don->phuong_thuc_thanh_toan !== 'tien_mat'
        ) {
            return $this->baoLoi(
                'Đơn hàng không hỗ trợ nhận món bằng QR.'
            );
        }

        if ($don->trang_thai === 'da_nhan') {
            return $this->baoLoi(
                'Đơn hàng đã được giao. Không thể nhận lại.',
                409
            );
        }

        if ($don->trang_thai !== 'san_sang') {
            return $this->baoLoi(
                'Đơn hàng không còn đủ điều kiện nhận món.'
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Mã QR hợp lệ.',
            'data' => [
                'id' => $don->id,
                'ma_don' => $don->ma_don,
                'tong_tien' => $don->tong_tien,
                'trang_thai' => $don->trang_thai,
                'trang_thai_thanh_toan' =>
                    $don->trang_thai_thanh_toan
            ]
        ])->header('Cache-Control', 'no-store, private');
    }

    public function xacNhan(
        Request $request,
        MaNhanMonService $service
    ) {
        $duLieu = $request->validate([
            'ma_qr' => ['required', 'string', 'max:100']
        ]);

        $ma = $duLieu['ma_qr'];
        $id = $this->layIdTuMa($ma);

        if ($id === null) {
            return $this->baoLoi('Mã QR không hợp lệ.');
        }

        return DB::transaction(function () use (
            $request, $service, $ma, $id
        ) {
            $don = DonHang::whereKey($id)
                ->lockForUpdate()
                ->first();

            if (!$don || !$service->xacMinhMa($ma, $don)) {
                return $this->baoLoi('Mã QR không hợp lệ.');
            }

            if (
                $don->hinh_thuc_nhan !== 'tai_quay'
                || $don->phuong_thuc_thanh_toan !== 'tien_mat'
            ) {
                return $this->baoLoi(
                    'Đơn hàng không hỗ trợ nhận món bằng QR.'
                );
            }

            if ($don->trang_thai === 'da_nhan') {
                return $this->baoLoi(
                    'Đơn hàng đã được giao. Không thể nhận lại.',
                    409
                );
            }

            if ($don->trang_thai !== 'san_sang') {
                return $this->baoLoi(
                    'Đơn hàng chưa sẵn sàng nhận món.'
                );
            }

            if (
                $don->trang_thai_thanh_toan
                !== 'da_thanh_toan'
            ) {
                return $this->baoLoi(
                    'Cần xác nhận thu tiền trước khi giao món.'
                );
            }

            $don->trang_thai = 'da_nhan';
            $don->save();

            $don->lichSuTrangThai()->create([
                'nguoi_dung_id' => $request->user()->id,
                'trang_thai_cu' => 'san_sang',
                'trang_thai_moi' => 'da_nhan',
                'ghi_chu' => 'Xác nhận giao món bằng mã QR.'
            ]);

            return response()->json([
                'success' => true,
                'message' =>
                    'Xác nhận giao món bằng QR thành công.',
                'data' => [
                    'id' => $don->id,
                    'ma_don' => $don->ma_don,
                    'trang_thai' => $don->trang_thai
                ]
            ])->header('Cache-Control', 'no-store, private');

        }, 3);
    }
}
