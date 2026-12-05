<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonHangMauSeeder extends Seeder
{
    public function run(): void
    {
        $danhSachDon = [
            [
                'ma_don' => 'CB-MAU-C6-001',
                'email' => 'khach1@campusbite.test',
                'ma_mon' => 'MA003',
                'so_luong' => 2
            ],
            [
                'ma_don' => 'CB-MAU-C6-002',
                'email' => 'khach2@campusbite.test',
                'ma_mon' => 'MA023',
                'so_luong' => 1
            ],
        ];

        $soDonMoi = 0;

        DB::transaction(function () use (
            $danhSachDon,
            &$soDonMoi
        ) {
            $soDonMoi = 0;

            foreach ($danhSachDon as $duLieu) {

                // 1. Tim tai khoan khach hang
                $khachHang = DB::table('nguoi_dung')
                    ->where('email', $duLieu['email'])
                    ->lockForUpdate()
                    ->first();

                if (!$khachHang) {
                    throw new \RuntimeException(
                        'Khong tim thay khach hang: '
                        . $duLieu['email']
                    );
                }

                $vaiTro = DB::table('vai_tro')
                    ->where('id', $khachHang->vai_tro_id)
                    ->value('ma_vai_tro');

                if (
                    $vaiTro !== 'customer' ||
                    $khachHang->trang_thai !== 'hoat_dong'
                ) {
                    throw new \RuntimeException(
                        'Tai khoan khach hang khong hop le.'
                    );
                }

                // 2. Khong tao trung don hang mau
                $donCu = DB::table('don_hang')
                    ->where('ma_don', $duLieu['ma_don'])
                    ->first();

                if ($donCu) {
                    if (
                        (int) $donCu->nguoi_dung_id !==
                        (int) $khachHang->id
                    ) {
                        throw new \RuntimeException(
                            'Ma don mau da duoc su dung.'
                        );
                    }

                    continue;
                }

                // 3. Lay mon an tu CSDL
                $mon = DB::table('mon')
                    ->where('ma_mon', $duLieu['ma_mon'])
                    ->where(
                        'tinh_trang',
                        'dang_kinh_doanh'
                    )
                    ->first();

                if (!$mon) {
                    throw new \RuntimeException(
                        'Khong tim thay mon an hop le.'
                    );
                }

                $danhMucHoatDong = DB::table('danh_muc')
                    ->where('id', $mon->danh_muc_id)
                    ->where('hoat_dong', true)
                    ->exists();

                if (!$danhMucHoatDong) {
                    throw new \RuntimeException(
                        'Danh muc mon an khong hoat dong.'
                    );
                }

                // Mon mau khong can tuy chon bat buoc
                $coTuyChonBatBuoc = DB::table(
                    'mon_nhom_tuy_chon'
                )
                    ->where('mon_id', $mon->id)
                    ->where(function ($query) {
                        $query
                            ->where('bat_buoc', true)
                            ->orWhere(
                                'so_luong_toi_thieu',
                                '>',
                                0
                            );
                    })
                    ->exists();

                if ($coTuyChonBatBuoc) {
                    throw new \RuntimeException(
                        'Mon mau yeu cau tuy chon bat buoc.'
                    );
                }

                // 4. Tim va khoa khung gio con cho
                $hienTai = now('Asia/Ho_Chi_Minh');

                $suatNhan = DB::table('suat_nhan')
                    ->where('trang_thai', 'mo')
                    ->where(
                        'ngay_nhan',
                        '>',
                        $hienTai->toDateString()
                    )
                    ->whereColumn(
                        'so_don_da_dat',
                        '<',
                        'so_don_toi_da'
                    )
                    ->orderBy('ngay_nhan')
                    ->orderBy('gio_bat_dau')
                    ->lockForUpdate()
                    ->first();

                if (!$suatNhan) {
                    throw new \RuntimeException(
                        'Khong con khung gio phu hop.'
                    );
                }

                // 5. Tinh tien tu gia trong CSDL
                $soLuong = (int) $duLieu['so_luong'];
                $giaMon = (int) $mon->gia;
                $tongTien = $giaMon * $soLuong;
                $thoiGian = now();

                // 6. Tao don hang
                $donHangId = DB::table('don_hang')
                    ->insertGetId([
                        'ma_don' => $duLieu['ma_don'],
                        'nguoi_dung_id' => $khachHang->id,
                        'suat_nhan_id' => $suatNhan->id,
                        'hinh_thuc_nhan' => 'tai_quay',
                        'vi_tri_giao' => null,
                        'ghi_chu' => 'Don hang mau C6',
                        'tong_tien' => $tongTien,
                        'phuong_thuc_thanh_toan' => 'tien_mat',
                        'trang_thai_thanh_toan' =>
                            'chua_thanh_toan',
                        'han_thanh_toan' => null,
                        'trang_thai' => 'moi',
                        'created_at' => $thoiGian,
                        'updated_at' => $thoiGian
                    ]);

                // 7. Luu chi tiet don hang
                DB::table('chi_tiet_don')->insert([
                    'don_hang_id' => $donHangId,
                    'mon_id' => $mon->id,
                    'ten_mon' => $mon->ten,
                    'so_luong' => $soLuong,
                    'gia_mon' => $giaMon,
                    'gia_tuy_chon' => 0,
                    'don_gia' => $giaMon,
                    'thanh_tien' => $tongTien,
                    'ghi_chu' => null,
                    'created_at' => $thoiGian,
                    'updated_at' => $thoiGian
                ]);

                // 8. Luu lich su trang thai
                DB::table('lich_su_trang_thai')->insert([
                    'don_hang_id' => $donHangId,
                    'nguoi_dung_id' => $khachHang->id,
                    'trang_thai_cu' => null,
                    'trang_thai_moi' => 'moi',
                    'ghi_chu' => 'Khoi tao don hang mau C6',
                    'created_at' => $thoiGian,
                    'updated_at' => $thoiGian
                ]);

                // 9. Giu suc chua khung gio
                $daCapNhat = DB::table('suat_nhan')
                    ->where('id', $suatNhan->id)
                    ->whereColumn(
                        'so_don_da_dat',
                        '<',
                        'so_don_toi_da'
                    )
                    ->increment('so_don_da_dat', 1, [
                        'updated_at' => $thoiGian
                    ]);

                if ($daCapNhat !== 1) {
                    throw new \RuntimeException(
                        'Khong the giu suc chua khung gio.'
                    );
                }

                $soDonMoi++;
            }
        }, 3);

        $this->command->info(
            'So don hang mau moi: ' . $soDonMoi
        );

        $this->command->info(
            'Hoan thanh Seeder don hang mau C6.'
        );
    }
}
