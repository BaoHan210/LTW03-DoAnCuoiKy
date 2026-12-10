<?php

namespace App\Services;

use App\Models\DonHang;
use App\Models\ThanhToan;

class XacMinhThanhToanService
{
    public function xacMinhChuKy(
        string $duLieu,
        string $chuKy,
        string $khoa
    ): bool {
        if ($khoa === '') {
            return false;
        }

        if (!preg_match('/^[a-f0-9]{64}$/D', $chuKy)) {
            return false;
        }

        return hash_equals(
            hash_hmac('sha256', $duLieu, $khoa),
            $chuKy
        );
    }

    public function khopGiaoDich(
        DonHang $don,
        ThanhToan $giaoDich,
        array $duLieu
    ): bool {
        return
            (int) $giaoDich->don_hang_id === (int) $don->id
            && $don->phuong_thuc_thanh_toan === 'momo'
            && $giaoDich->cong_thanh_toan === 'momo'
            && is_string($duLieu['orderId'] ?? null)
            && $duLieu['orderId'] === $giaoDich->ma_don_momo
            && is_string($duLieu['requestId'] ?? null)
            && $duLieu['requestId'] === $giaoDich->ma_yeu_cau
            && is_int($duLieu['amount'] ?? null)
            && $duLieu['amount'] > 0
            && $duLieu['amount'] === $don->tong_tien
            && $duLieu['amount'] === $giaoDich->so_tien;
    }
}
