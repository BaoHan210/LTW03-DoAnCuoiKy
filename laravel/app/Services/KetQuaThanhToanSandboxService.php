<?php

namespace App\Services;

use App\Models\DonHang;
use App\Models\ThanhToan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KetQuaThanhToanSandboxService
{
    public function xuLyKiemThu(
        string $payload,
        string $signature,
        string $key
    ): ThanhToan {
        if (
            !app()->environment('testing')
            || DB::connection()->getDatabaseName() !== 'campusbite_c7_test'
            || DB::selectOne('SELECT DATABASE() AS db')->db !== 'campusbite_c7_test'
        ) {
            throw new \RuntimeException(
                'Chi cho phep trong database kiem thu.'
            );
        }

        $verify = app(XacMinhThanhToanService::class);

        if (!$verify->xacMinhChuKy($payload, $signature, $key)) {
            $this->tuChoi();
        }

        $data = json_decode($payload, true);

        if (
            !is_array($data)
            || !is_string($data['orderId'] ?? null)
            || !is_string($data['transId'] ?? null)
            || !preg_match('/^[A-Za-z0-9_-]{1,100}$/D', $data['transId'])
            || ($data['resultCode'] ?? null) !== 0
        ) {
            $this->tuChoi();
        }

        return DB::transaction(function () use ($data, $verify) {

            $don = DonHang::where(
                'ma_don', $data['orderId']
            )->lockForUpdate()->firstOrFail();

            $gd = ThanhToan::where(
                'don_hang_id', $don->id
            )->where(
                'cong_thanh_toan', 'momo'
            )->lockForUpdate()->sole();

            if (!$verify->khopGiaoDich($don, $gd, $data)) {
                $this->tuChoi();
            }

            if (
                $gd->trang_thai === 'thanh_cong'
                && $don->trang_thai_thanh_toan === 'da_thanh_toan'
                && $gd->ma_giao_dich_momo === $data['transId']
            ) {
                return $gd;
            }

            if (
                $gd->trang_thai !== 'cho_thanh_toan'
                || $don->trang_thai !== 'moi'
                || $don->trang_thai_thanh_toan !== 'chua_thanh_toan'
                || !$don->han_thanh_toan
                || now()->greaterThanOrEqualTo($don->han_thanh_toan)
            ) {
                $this->tuChoi();
            }

            if (ThanhToan::where(
                'ma_giao_dich_momo', $data['transId']
            )->exists()) {
                $this->tuChoi();
            }

            $gd->update([
                'trang_thai' => 'thanh_cong',
                'ma_giao_dich_momo' => $data['transId'],
                'ma_ket_qua' => '0',
                'thong_bao' => 'Ket qua kiem thu noi bo',
                'thoi_gian_thanh_toan' => now()
            ]);

            $don->update([
                'trang_thai_thanh_toan' => 'da_thanh_toan'
            ]);

            return $gd->fresh();

        }, 3);
    }

    private function tuChoi(): never
    {
        throw ValidationException::withMessages([
            'thanh_toan' => [
                'Ket qua thanh toan khong hop le.'
            ]
        ]);
    }
}
