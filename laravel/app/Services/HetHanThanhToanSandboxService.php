<?php

namespace App\Services;

use App\Models\DonHang;
use App\Models\ThanhToan;
use App\Models\SuatNhan;
use Illuminate\Support\Facades\DB;

class HetHanThanhToanSandboxService
{
    public function xuLyKiemThu(int $donHangId): bool
    {
        if (
            !app()->environment('testing')
            || DB::connection()->getDatabaseName() !== 'campusbite_c7_test'
            || DB::selectOne('SELECT DATABASE() AS db')->db !== 'campusbite_c7_test'
        ) {
            throw new \RuntimeException(
                'Chi cho phep trong database kiem thu.'
            );
        }

        return DB::transaction(function () use ($donHangId) {

            $don = DonHang::whereKey($donHangId)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $don->phuong_thuc_thanh_toan !== 'momo'
                || $don->trang_thai !== 'moi'
                || $don->trang_thai_thanh_toan !== 'chua_thanh_toan'
                || !$don->han_thanh_toan
                || now()->lessThan($don->han_thanh_toan)
            ) {
                return false;
            }

            $gd = ThanhToan::where(
                'don_hang_id', $don->id
            )->where(
                'cong_thanh_toan', 'momo'
            )->lockForUpdate()->sole();

            if (
                $gd->trang_thai !== 'cho_thanh_toan'
                || $gd->ma_giao_dich_momo !== null
            ) {
                return false;
            }

            $suat = SuatNhan::whereKey($don->suat_nhan_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($suat->so_don_da_dat <= 0) {
                throw new \RuntimeException(
                    'Suc chua khong nhat quan.'
                );
            }

            $gd->update([
                'trang_thai' => 'het_han',
                'thong_bao' => 'Het han kiem thu noi bo'
            ]);

            $don->update([
                'trang_thai' => 'da_huy'
            ]);

            $suat->decrement('so_don_da_dat');

            $don->lichSuTrangThai()->create([
                'nguoi_dung_id' => null,
                'trang_thai_cu' => 'moi',
                'trang_thai_moi' => 'da_huy',
                'ghi_chu' => 'Het han thanh toan kiem thu.'
            ]);

            return true;

        }, 3);
    }
}
