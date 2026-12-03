<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VaiTroSeeder extends Seeder
{
    public function run(): void
    {
        $thoiGian = now();

        DB::table('vai_tro')->upsert([
            [
                'ma_vai_tro' => 'customer',
                'ten_vai_tro' => 'Khách hàng',
                'created_at' => $thoiGian,
                'updated_at' => $thoiGian,
            ],
            [
                'ma_vai_tro' => 'kitchen',
                'ten_vai_tro' => 'Nhân viên nhà bếp',
                'created_at' => $thoiGian,
                'updated_at' => $thoiGian,
            ],
            [
                'ma_vai_tro' => 'admin',
                'ten_vai_tro' => 'Quản trị viên',
                'created_at' => $thoiGian,
                'updated_at' => $thoiGian,
            ],
        ], ['ma_vai_tro'], [
            'ten_vai_tro',
            'updated_at'
        ]);
    }
}