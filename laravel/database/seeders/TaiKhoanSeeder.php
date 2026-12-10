<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TaiKhoanSeeder extends Seeder
{
    public function run(): void
    {
        $vaiTroAdmin = DB::table('vai_tro')
            ->where('ma_vai_tro', 'admin')
            ->value('id');

        $vaiTroCustomer = DB::table('vai_tro')
            ->where('ma_vai_tro', 'customer')
            ->value('id');

        $vaiTroKitchen = DB::table('vai_tro')
            ->where('ma_vai_tro', 'kitchen')
            ->value('id');

        if (!$vaiTroAdmin || !$vaiTroCustomer || !$vaiTroKitchen) {
            throw new \RuntimeException(
                'Can chay VaiTroSeeder truoc.'
            );
        }

        $danhSachTaiKhoan = [
            [
                'ho_ten' => 'Nguyễn Thị Ngọc Bình',
                'email' => 'binh@campusbite.test',
                'so_dien_thoai' => '0000000001',
                'vai_tro_id' => $vaiTroAdmin,
                'bien_mat_khau' => 'C6_ADMIN_BINH_PASSWORD'
            ],
            [
                'ho_ten' => 'Phan Thị Bảo Hân',
                'email' => 'han@campusbite.test',
                'so_dien_thoai' => '0000000002',
                'vai_tro_id' => $vaiTroAdmin,
                'bien_mat_khau' => 'C6_ADMIN_HAN_PASSWORD'
            ],
            [
                'ho_ten' => 'Nguyễn Thị Trinh',
                'email' => 'trinh@campusbite.test',
                'so_dien_thoai' => '0000000003',
                'vai_tro_id' => $vaiTroAdmin,
                'bien_mat_khau' => 'C6_ADMIN_TRINH_PASSWORD'
            ],
            [
                'ho_ten' => 'Lê Thị A Na',
                'email' => 'na@campusbite.test',
                'so_dien_thoai' => '0000000004',
                'vai_tro_id' => $vaiTroAdmin,
                'bien_mat_khau' => 'C6_ADMIN_NA_PASSWORD'
            ],
            [
                'ho_ten' => 'Khách hàng mẫu 1',
                'email' => 'khach1@campusbite.test',
                'so_dien_thoai' => '0000000005',
                'vai_tro_id' => $vaiTroCustomer,
                'bien_mat_khau' => 'C6_CUSTOMER_1_PASSWORD'
            ],
            [
                'ho_ten' => 'Khách hàng mẫu 2',
                'email' => 'khach2@campusbite.test',
                'so_dien_thoai' => '0000000006',
                'vai_tro_id' => $vaiTroCustomer,
                'bien_mat_khau' => 'C6_CUSTOMER_2_PASSWORD'
            ],
            [
                'ho_ten' => 'Nhân viên nhà bếp',
                'email' => 'bep@campusbite.test',
                'so_dien_thoai' => '0000000007',
                'vai_tro_id' => $vaiTroKitchen,
                'bien_mat_khau' => 'C6_KITCHEN_PASSWORD'
            ],
        ];

        $soTaiKhoanMoi = 0;

        DB::transaction(function () use (
            $danhSachTaiKhoan,
            &$soTaiKhoanMoi
        ) {
            foreach ($danhSachTaiKhoan as $taiKhoan) {

                $daTonTai = DB::table('nguoi_dung')
                    ->where('email', $taiKhoan['email'])
                    ->first();

                // Khong ghi de tai khoan da ton tai
                if ($daTonTai) {
                    if (
                        (int) $daTonTai->vai_tro_id !==
                        (int) $taiKhoan['vai_tro_id']
                    ) {
                        throw new \RuntimeException(
                            'Tai khoan trung email nhung khac vai tro: '
                            . $taiKhoan['email']
                        );
                    }

                    continue;
                }

                $matKhau = env(
                    $taiKhoan['bien_mat_khau']
                );

                if (
                    !is_string($matKhau) ||
                    strlen($matKhau) < 12
                ) {
                    throw new \RuntimeException(
                        'Can cau hinh mat khau it nhat 12 ky tu: '
                        . $taiKhoan['bien_mat_khau']
                    );
                }

                DB::table('nguoi_dung')->insert([
                    'ho_ten' => $taiKhoan['ho_ten'],
                    'email' => $taiKhoan['email'],
                    'so_dien_thoai' =>
                        $taiKhoan['so_dien_thoai'],
                    'vai_tro_id' =>
                        $taiKhoan['vai_tro_id'],
                    'mat_khau' => Hash::make($matKhau),
                    'trang_thai' => 'hoat_dong',
                    'remember_token' => null,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $soTaiKhoanMoi++;
            }
        });

        $this->command->info(
            'So tai khoan moi: ' . $soTaiKhoanMoi
        );

        $this->command->info(
            'Hoan thanh Seeder tai khoan C6.'
        );
    }
}
