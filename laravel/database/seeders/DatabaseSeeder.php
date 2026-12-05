<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            VaiTroSeeder::class,
            ThucDonSeeder::class,
            SuatNhanSeeder::class,
        ]);

        // C6 - Khoi tao tai khoan va don hang mau
        if (env('C6_SEED_TAI_KHOAN', false)) {
            $this->call([
                TaiKhoanSeeder::class,
                DonHangMauSeeder::class,
            ]);
        }
    }
}
