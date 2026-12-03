<?php

namespace App\Services;

use App\Models\SuatNhan;
use Illuminate\Validation\ValidationException;

class SuatNhanService
{
    // Lấy danh sách khung giờ còn chỗ
    public function danhSach(): array
    {
        $hienTai = now('Asia/Ho_Chi_Minh');

        return SuatNhan::where('trang_thai', 'mo')
            ->whereColumn(
                'so_don_da_dat',
                '<',
                'so_don_toi_da'
            )
            ->where(function ($query) use ($hienTai) {
                $query->where(
                    'ngay_nhan',
                    '>',
                    $hienTai->toDateString()
                )->orWhere(function ($q) use ($hienTai) {
                    $q->where(
                        'ngay_nhan',
                        $hienTai->toDateString()
                    )->where(
                        'gio_bat_dau',
                        '>',
                        $hienTai->format('H:i:s')
                    );
                });
            })
            ->orderBy('ngay_nhan')
            ->orderBy('gio_bat_dau')
            ->get()
            ->map(function ($suat) {
                return [
                    'id' => $suat->id,
                    'ngay_nhan' =>
                        $suat->ngay_nhan->format('Y-m-d'),
                    'gio_bat_dau' => $suat->gio_bat_dau,
                    'gio_ket_thuc' => $suat->gio_ket_thuc,
                    'so_don_toi_da' => $suat->so_don_toi_da,
                    'so_don_da_dat' => $suat->so_don_da_dat,

                    'so_cho_con_lai' =>
                        $suat->so_don_toi_da
                        - $suat->so_don_da_dat,

                    'trang_thai' => $suat->trang_thai
                ];
            })->all();
    }

    // Khóa và kiểm tra khung giờ khi đặt đơn
    // Phải gọi bên trong Transaction
    public function khoaVaKiemTra(int $id): SuatNhan
    {
        $suat = SuatNhan::whereKey($id)
            ->lockForUpdate()
            ->first();

        if (!$suat || $suat->trang_thai !== 'mo') {
            throw ValidationException::withMessages([
                'suat_nhan_id' => [
                    'Khung giờ không tồn tại hoặc đã đóng.'
                ]
            ]);
        }

        $thoiGianNhan = \Illuminate\Support\Carbon::parse(
            $suat->ngay_nhan->format('Y-m-d')
            . ' ' . $suat->gio_bat_dau,
            'Asia/Ho_Chi_Minh'
        );

        if ($thoiGianNhan->lessThanOrEqualTo(
            now('Asia/Ho_Chi_Minh')
        )) {
            throw ValidationException::withMessages([
                'suat_nhan_id' => [
                    'Khung giờ nhận món đã qua.'
                ]
            ]);
        }

        if (
            $suat->so_don_da_dat
            >= $suat->so_don_toi_da
        ) {
            throw ValidationException::withMessages([
                'suat_nhan_id' => [
                    'Khung giờ này đã hết chỗ.'
                ]
            ]);
        }

        return $suat;
    }
}