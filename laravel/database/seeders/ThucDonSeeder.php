<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\DanhMuc;
use App\Models\Mon;
use App\Models\NhomTuyChon;
use App\Models\TuyChon;

class ThucDonSeeder extends Seeder
{
    public function run(): void
    {
        $duongDan = database_path(
            'seeders/mon-an.json'
        );

        if (!is_file($duongDan)) {
            throw new \RuntimeException(
                'Không tìm thấy file mon-an.json.'
            );
        }

        $danhSachMon = json_decode(
            file_get_contents($duongDan),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        DB::transaction(function () use ($danhSachMon) {

            foreach ($danhSachMon as $duLieuMon) {

                // 1. Tạo danh mục món ăn
                $danhMuc = DanhMuc::firstOrCreate(
                    [
                        'ten' => $duLieuMon['danh_muc']
                    ],
                    [
                        'hoat_dong' => true,
                        'thu_tu' => 0
                    ]
                );

                // 2. Tạo hoặc cập nhật món ăn
                $mon = Mon::updateOrCreate(
                    [
                        'id' => $duLieuMon['id']
                    ],
                    [
                        'danh_muc_id' => $danhMuc->id,
                        'ma_mon' => $duLieuMon['ma_mon'],
                        'ten' => $duLieuMon['ten'],
                        'mo_ta' => $duLieuMon['mo_ta'] ?? null,
                        'gia' => $duLieuMon['gia'],
                        'hinh_anh' => $duLieuMon['hinh_anh'] ?? null,
                        'tinh_trang' => $duLieuMon['tinh_trang']
                    ]
                );

                $lienKetNhom = [];

                // 3. Xử lý nhóm tùy chọn
                foreach (
                    $duLieuMon['nhom_tuy_chon'] ?? []
                    as $thuTuNhom => $duLieuNhom
                ) {

                    $nhom = NhomTuyChon::updateOrCreate(
                        [
                            'id' => $duLieuNhom['id']
                        ],
                        [
                            'ten' => $duLieuNhom['ten'],
                            'hoat_dong' => true
                        ]
                    );

                    // 4. Xử lý từng tùy chọn
                    foreach (
                        $duLieuNhom['lua_chon'] ?? []
                        as $thuTu => $duLieuTuyChon
                    ) {

                        TuyChon::updateOrCreate(
                            [
                                'id' => $duLieuTuyChon['id']
                            ],
                            [
                                'nhom_tuy_chon_id' => $nhom->id,
                                'ten' => $duLieuTuyChon['ten'],
                                'gia_them' =>
                                    $duLieuTuyChon['gia_cong_them'],
                                'hoat_dong' => true,
                                'thu_tu' => $thuTu
                            ]
                        );
                    }

                    // 5. Thiết lập quan hệ món - nhóm
                    $lienKetNhom[$nhom->id] = [
                        'bat_buoc' =>
                            $duLieuNhom['bat_buoc'],

                        'so_luong_toi_thieu' =>
                            $duLieuNhom['so_luong_toi_thieu'],

                        'so_luong_toi_da' =>
                            $duLieuNhom['so_luong_toi_da'],

                        'thu_tu' => $thuTuNhom
                    ];
                }

                $mon->nhomTuyChon()->sync(
                    $lienKetNhom
                );
            }

            // 6. C6 bổ sung: Tạo danh mục chưa có món ăn
            DanhMuc::firstOrCreate(
                [
                    'ten' => 'Món tráng miệng'
                ],
                [
                    'mo_ta' => 'Danh mục dành cho các món tráng miệng.',
                    'hoat_dong' => true,
                    'thu_tu' => 6
                ]
            );
        });

        $this->command->info(
            'Nhap du lieu thuc don thanh cong.'
        );
    }
}
