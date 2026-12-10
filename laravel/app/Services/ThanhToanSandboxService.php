<?php

namespace App\Services;

use App\Models\DonHang;
use App\Models\ThanhToan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ThanhToanSandboxService
{
    public function taoYeuCauNoiBo(int $donHangId): ThanhToan
    {
        return DB::transaction(function () use ($donHangId) {

            $don = DonHang::whereKey($donHangId)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $don->phuong_thuc_thanh_toan !== 'momo'
                || $don->trang_thai !== 'moi'
                || $don->trang_thai_thanh_toan !== 'chua_thanh_toan'
                || !$don->han_thanh_toan
                || now()->greaterThanOrEqualTo($don->han_thanh_toan)
                || $don->tong_tien <= 0
            ) {
                throw ValidationException::withMessages([
                    'thanh_toan' => [
                        'Don hang khong du dieu kien thanh toan.'
                    ]
                ]);
            }

            $giaoDich = ThanhToan::where(
                'don_hang_id',
                $don->id
            )->where(
                'cong_thanh_toan',
                'momo'
            )->first();

            if ($giaoDich) {
                if (
                    $giaoDich->so_tien !== $don->tong_tien
                    || $giaoDich->trang_thai !== 'cho_thanh_toan'
                ) {
                    throw ValidationException::withMessages([
                        'thanh_toan' => [
                            'Giao dich can duoc doi soat.'
                        ]
                    ]);
                }

                return $giaoDich;
            }

            return ThanhToan::create([
                'don_hang_id' => $don->id,
                'cong_thanh_toan' => 'momo',
                'ma_yeu_cau' => (string) Str::uuid(),
                'ma_don_momo' => $don->ma_don,
                'so_tien' => $don->tong_tien,
                'trang_thai' => 'cho_thanh_toan'
            ]);

        }, 3);
    }
}
