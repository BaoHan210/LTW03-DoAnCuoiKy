<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\SuatNhan;

class SuatNhanSeeder extends Seeder
{
    public function run(): void
    {
        // Ngay bat dau: ngay mai
        $ngayBatDau = Carbon::now('Asia/Ho_Chi_Minh')
            ->addDay()
            ->startOfDay();

        $soNgay = 7;
        $soSuatMoiNgay = 16;
        $thoiLuongSuat = 15;
        $sucChua = 10;

        $soSuatMoi = 0;

        DB::transaction(function () use (
            $ngayBatDau,
            $soNgay,
            $soSuatMoiNgay,
            $thoiLuongSuat,
            $sucChua,
            &$soSuatMoi
        ) {
            for ($ngay = 0; $ngay < $soNgay; $ngay++) {

                $ngayNhan = $ngayBatDau->copy()
                    ->addDays($ngay);

                $gioBatDau = $ngayNhan->copy()
                    ->setTime(10, 0, 0);

                for ($i = 0; $i < $soSuatMoiNgay; $i++) {

                    $batDau = $gioBatDau->copy()
                        ->addMinutes($i * $thoiLuongSuat);

                    $ketThuc = $batDau->copy()
                        ->addMinutes($thoiLuongSuat);

                    $suat = SuatNhan::firstOrCreate(
                        [
                            'ngay_nhan' =>
                                $ngayNhan->toDateString(),

                            'gio_bat_dau' =>
                                $batDau->format('H:i:s'),

                            'gio_ket_thuc' =>
                                $ketThuc->format('H:i:s')
                        ],
                        [
                            'so_don_toi_da' => $sucChua,
                            'so_don_da_dat' => 0,
                            'trang_thai' => 'mo'
                        ]
                    );

                    if ($suat->wasRecentlyCreated) {
                        $soSuatMoi++;
                    }
                }
            }
        });

        $this->command->info(
            'Khoang ngay: '
            . $ngayBatDau->toDateString()
            . ' den '
            . $ngayBatDau->copy()->addDays(6)->toDateString()
        );

        $this->command->info(
            'So khung gio muc tieu: 112.'
        );

        $this->command->info(
            'So khung gio moi duoc tao: ' . $soSuatMoi
        );

        $this->command->info(
            'Da hoan thanh Seeder khung gio C6.'
        );
    }
}