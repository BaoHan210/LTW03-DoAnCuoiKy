
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kiem tra du lieu truoc khi them rang buoc

        if (DB::table('suat_nhan')
            ->whereColumn('so_don_da_dat', '>', 'so_don_toi_da')
            ->exists()) {
            throw new RuntimeException(
                'Du lieu suc chua khung gio khong hop le.'
            );
        }

        if (DB::table('suat_nhan')
            ->whereRaw(
                'TIME_TO_SEC(gio_ket_thuc) - TIME_TO_SEC(gio_bat_dau) <> 900'
            )->exists()) {
            throw new RuntimeException(
                'Khung gio nhan mon phai keo dai 15 phut.'
            );
        }

        if (DB::table('mon_nhom_tuy_chon')
            ->whereRaw(
                'so_luong_toi_thieu > so_luong_toi_da
                 OR (bat_buoc = 1 AND so_luong_toi_da < 1)'
            )->exists()) {
            throw new RuntimeException(
                'Gioi han tuy chon khong hop le.'
            );
        }

        if (DB::table('chi_tiet_don')
            ->whereRaw(
                'so_luong NOT BETWEEN 1 AND 20
                 OR don_gia <> gia_mon + gia_tuy_chon
                 OR thanh_tien <> don_gia * so_luong'
            )->exists()) {
            throw new RuntimeException(
                'Du lieu chi tiet don hang khong hop le.'
            );
        }

        $trungTuyChon = DB::table('tuy_chon')
            ->select('nhom_tuy_chon_id', 'ten')
            ->groupBy('nhom_tuy_chon_id', 'ten')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($trungTuyChon) {
            throw new RuntimeException(
                'Co tuy chon trung ten trong cung mot nhom.'
            );
        }

        if (DB::table('vai_tro')
            ->whereNotIn('ma_vai_tro', [
                'customer', 'kitchen', 'admin'
            ])->exists()) {
            throw new RuntimeException(
                'Ma vai tro khong hop le.'
            );
        }

        $trangThaiDon = [
            'moi',
            'dang_lam',
            'san_sang',
            'da_nhan',
            'da_huy'
        ];

        if (DB::table('don_hang')
            ->where(function ($query) use ($trangThaiDon) {
                $query->whereNotIn('trang_thai', $trangThaiDon)
                    ->orWhereNotIn('hinh_thuc_nhan', [
                        'tai_quay', 'giao_tan_noi'
                    ])
                    ->orWhereNotIn('phuong_thuc_thanh_toan', [
                        'tien_mat', 'momo'
                    ]);
            })->exists()) {
            throw new RuntimeException(
                'Du lieu don hang khong hop le.'
            );
        }

        if (DB::table('lich_su_trang_thai')
            ->where(function ($query) use ($trangThaiDon) {
                $query->whereNotIn('trang_thai_moi', $trangThaiDon)
                    ->orWhere(function ($q) use ($trangThaiDon) {
                        $q->whereNotNull('trang_thai_cu')
                            ->whereNotIn(
                                'trang_thai_cu',
                                $trangThaiDon
                            );
                    });
            })->exists()) {
            throw new RuntimeException(
                'Lich su trang thai khong hop le.'
            );
        }

        // 2. Dong bo trang thai mac dinh cua mon an

        DB::table('mon')
            ->where('tinh_trang', 'dang_ban')
            ->update([
                'tinh_trang' => 'dang_kinh_doanh'
            ]);

        DB::statement("
            ALTER TABLE mon
            ALTER COLUMN tinh_trang
            SET DEFAULT 'dang_kinh_doanh'
        ");

        // 3. CHECK cho vai tro

        DB::statement("
            ALTER TABLE vai_tro
            ADD CONSTRAINT chk_c6_ma_vai_tro
            CHECK (
                ma_vai_tro IN (
                    'customer',
                    'kitchen',
                    'admin'
                )
            )
        ");

        // 4. UNIQUE cho ten tuy chon trong cung mot nhom

        Schema::table('tuy_chon', function (Blueprint $table) {
            $table->unique(
                ['nhom_tuy_chon_id', 'ten'],
                'uq_c6_tuy_chon_nhom_ten'
            );
        });

        // 5. CHECK gioi han lua chon

        DB::statement("
            ALTER TABLE mon_nhom_tuy_chon
            ADD CONSTRAINT chk_c6_gioi_han_tuy_chon
            CHECK (
                so_luong_toi_thieu <= so_luong_toi_da
                AND (
                    bat_buoc = 0
                    OR so_luong_toi_da >= 1
                )
            )
        ");

        // 6. CHECK suc chua khung gio

        DB::statement("
            ALTER TABLE suat_nhan
            ADD CONSTRAINT chk_c6_suc_chua
            CHECK (
                so_don_da_dat <= so_don_toi_da
            )
        ");

        // 7. CHECK thoi luong khung gio 15 phut

        DB::statement("
            ALTER TABLE suat_nhan
            ADD CONSTRAINT chk_c6_thoi_gian_suat
            CHECK (
                TIME_TO_SEC(gio_ket_thuc)
                - TIME_TO_SEC(gio_bat_dau) = 900
            )
        ");

        // 8. CHECK trang thai don hang

        DB::statement("
            ALTER TABLE don_hang
            ADD CONSTRAINT chk_c6_trang_thai_don
            CHECK (
                trang_thai IN (
                    'moi',
                    'dang_lam',
                    'san_sang',
                    'da_nhan',
                    'da_huy'
                )
            )
        ");

        // 9. CHECK hinh thuc nhan mon

        DB::statement("
            ALTER TABLE don_hang
            ADD CONSTRAINT chk_c6_hinh_thuc_nhan
            CHECK (
                hinh_thuc_nhan IN (
                    'tai_quay',
                    'giao_tan_noi'
                )
            )
        ");

        // 10. CHECK phuong thuc thanh toan

        DB::statement("
            ALTER TABLE don_hang
            ADD CONSTRAINT chk_c6_phuong_thuc_tt
            CHECK (
                phuong_thuc_thanh_toan IN (
                    'tien_mat',
                    'momo'
                )
            )
        ");

        // 11. CHECK so luong mon

        DB::statement("
            ALTER TABLE chi_tiet_don
            ADD CONSTRAINT chk_c6_so_luong_mon
            CHECK (
                so_luong BETWEEN 1 AND 20
            )
        ");

        // 12. CHECK don gia

        DB::statement("
            ALTER TABLE chi_tiet_don
            ADD CONSTRAINT chk_c6_don_gia
            CHECK (
                don_gia = gia_mon + gia_tuy_chon
            )
        ");

        // 13. CHECK thanh tien

        DB::statement("
            ALTER TABLE chi_tiet_don
            ADD CONSTRAINT chk_c6_thanh_tien
            CHECK (
                thanh_tien = don_gia * so_luong
            )
        ");

        // 14. CHECK lich su trang thai cu

        DB::statement("
            ALTER TABLE lich_su_trang_thai
            ADD CONSTRAINT chk_c6_trang_thai_cu
            CHECK (
                trang_thai_cu IS NULL
                OR trang_thai_cu IN (
                    'moi',
                    'dang_lam',
                    'san_sang',
                    'da_nhan',
                    'da_huy'
                )
            )
        ");

        // 15. CHECK lich su trang thai moi

        DB::statement("
            ALTER TABLE lich_su_trang_thai
            ADD CONSTRAINT chk_c6_trang_thai_moi
            CHECK (
                trang_thai_moi IN (
                    'moi',
                    'dang_lam',
                    'san_sang',
                    'da_nhan',
                    'da_huy'
                )
            )
        ");

        // 16. INDEX ho tro truy van danh muc

        Schema::table('danh_muc', function (Blueprint $table) {
            $table->index(
                ['hoat_dong', 'thu_tu'],
                'idx_c6_danh_muc_hoat_dong'
            );
        });

        // 17. INDEX ho tro loc va sap xep mon an

        Schema::table('mon', function (Blueprint $table) {
            $table->index(
                ['tinh_trang', 'danh_muc_id', 'gia'],
                'idx_c6_mon_loc_gia'
            );

            $table->index(
                'ten',
                'idx_c6_mon_ten'
            );
        });

        // 18. INDEX ho tro truy van tuy chon

        Schema::table('tuy_chon', function (Blueprint $table) {
            $table->index(
                ['nhom_tuy_chon_id', 'hoat_dong', 'thu_tu'],
                'idx_c6_tuy_chon_nhom'
            );
        });

        // 19. INDEX ho tro truy van khung gio

        Schema::table('suat_nhan', function (Blueprint $table) {
            $table->index(
                ['trang_thai', 'ngay_nhan', 'gio_bat_dau'],
                'idx_c6_suat_nhan'
            );
        });

        // 20. INDEX ho tro tra cuu don cua khach

        Schema::table('don_hang', function (Blueprint $table) {
            $table->index(
                ['nguoi_dung_id', 'created_at'],
                'idx_c6_don_khach_hang'
            );
        });
    }

    public function down(): void
    {
        // 1. Xoa cac INDEX bo sung

        Schema::table('don_hang', function (Blueprint $table) {
            $table->dropIndex('idx_c6_don_khach_hang');
        });

        Schema::table('suat_nhan', function (Blueprint $table) {
            $table->dropIndex('idx_c6_suat_nhan');
        });

        Schema::table('tuy_chon', function (Blueprint $table) {
            $table->dropIndex('idx_c6_tuy_chon_nhom');
        });

        Schema::table('mon', function (Blueprint $table) {
            $table->dropIndex('idx_c6_mon_loc_gia');
            $table->dropIndex('idx_c6_mon_ten');
        });

        Schema::table('danh_muc', function (Blueprint $table) {
            $table->dropIndex('idx_c6_danh_muc_hoat_dong');
        });

        // 2. Xoa cac CHECK bo sung

        $rangBuoc = [
            'lich_su_trang_thai' => [
                'chk_c6_trang_thai_cu',
                'chk_c6_trang_thai_moi'
            ],
            'chi_tiet_don' => [
                'chk_c6_so_luong_mon',
                'chk_c6_don_gia',
                'chk_c6_thanh_tien'
            ],
            'don_hang' => [
                'chk_c6_trang_thai_don',
                'chk_c6_hinh_thuc_nhan',
                'chk_c6_phuong_thuc_tt'
            ],
            'suat_nhan' => [
                'chk_c6_suc_chua',
                'chk_c6_thoi_gian_suat'
            ],
            'mon_nhom_tuy_chon' => [
                'chk_c6_gioi_han_tuy_chon'
            ],
            'vai_tro' => [
                'chk_c6_ma_vai_tro'
            ]
        ];

        foreach ($rangBuoc as $bang => $danhSach) {
            foreach ($danhSach as $ten) {
                DB::statement(
                    "ALTER TABLE `$bang`
                     DROP CONSTRAINT `$ten`"
                );
            }
        }

        // 3. Xoa UNIQUE bo sung

        Schema::table('tuy_chon', function (Blueprint $table) {
            $table->dropUnique(
                'uq_c6_tuy_chon_nhom_ten'
            );
        });

        // 4. Khoi phuc gia tri mac dinh cua C5

        DB::statement("
            ALTER TABLE mon
            ALTER COLUMN tinh_trang
            SET DEFAULT 'dang_ban'
        ");
    }
};
