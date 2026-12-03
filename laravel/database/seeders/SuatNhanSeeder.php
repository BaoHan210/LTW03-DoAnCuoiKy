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
        $ngayNhan = Carbon::now('Asia/Ho_Chi_Minh')
            ->addDay()
            ->startOfDay();

        $gioBatDau = $ngayNhan->copy()
            ->setTime(10, 0, 0);

        DB::transaction(function () use (
            $ngayNhan,
            $gioBatDau
        ) {
            for ($i = 0; $i < 16; $i++) {

                $batDau = $gioBatDau->copy()
                    ->addMinutes($i * 15);

                $ketThuc = $batDau->copy()
                    ->addMinutes(15);

                SuatNhan::firstOrCreate(
                    [
                        'ngay_nhan' =>
                            $ngayNhan->toDateString(),

                        'gio_bat_dau' =>
                            $batDau->format('H:i:s'),

                        'gio_ket_thuc' =>
                            $ketThuc->format('H:i:s')
                    ],
                    [
                        'so_don_toi_da' => 10,
                        'so_don_da_dat' => 0,
                        'trang_thai' => 'mo'
                    ]
                );
            }
        });

        $this->command->info(
            'Da tao du lieu khung gio nhan mon.'
        );
    }
}