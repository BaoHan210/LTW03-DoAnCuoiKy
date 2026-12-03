<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Khung giờ nhận món
        Schema::create('suat_nhan', function (Blueprint $table) {
            $table->id();
            $table->date('ngay_nhan');
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');

            $table->unsignedInteger('so_don_toi_da')
                ->default(10);

            $table->unsignedInteger('so_don_da_dat')
                ->default(0);

            $table->string('trang_thai', 30)
                ->default('mo');

            $table->unique([
                'ngay_nhan',
                'gio_bat_dau',
                'gio_ket_thuc'
            ]);

            $table->timestamps();
        });

        // 2. Đơn hàng
        Schema::create('don_hang', function (Blueprint $table) {
            $table->id();

            $table->string('ma_don', 50)->unique();

            $table->foreignId('nguoi_dung_id')
                ->constrained('nguoi_dung')
                ->restrictOnDelete();

            $table->foreignId('suat_nhan_id')
                ->constrained('suat_nhan')
                ->restrictOnDelete();

            $table->string('hinh_thuc_nhan', 30);

            $table->string('vi_tri_giao', 255)
                ->nullable();

            $table->text('ghi_chu')->nullable();

            $table->unsignedBigInteger('tong_tien')
                ->default(0);

            $table->string(
                'phuong_thuc_thanh_toan',
                30
            );

            $table->string(
                'trang_thai_thanh_toan',
                30
            )->default('chua_thanh_toan');

            $table->dateTime('han_thanh_toan')
                ->nullable();

            $table->string('trang_thai', 30)
                ->default('moi');

            $table->index([
                'trang_thai',
                'created_at'
            ]);

            $table->timestamps();
        });

        // 3. Chi tiết đơn hàng
        Schema::create('chi_tiet_don', function (Blueprint $table) {
            $table->id();

            $table->foreignId('don_hang_id')
                ->constrained('don_hang')
                ->cascadeOnDelete();

            $table->foreignId('mon_id')
                ->nullable()
                ->constrained('mon')
                ->nullOnDelete();

            $table->string('ten_mon', 150);

            $table->unsignedInteger('so_luong');

            $table->unsignedBigInteger('gia_mon');

            $table->unsignedBigInteger('gia_tuy_chon')
                ->default(0);

            $table->unsignedBigInteger('don_gia');

            $table->unsignedBigInteger('thanh_tien');

            $table->text('ghi_chu')->nullable();

            $table->timestamps();
        });

        // 4. Chi tiết tùy chọn của từng món
        Schema::create('chi_tiet_tuy_chon', function (Blueprint $table) {
            $table->id();

            $table->foreignId('chi_tiet_don_id')
                ->constrained('chi_tiet_don')
                ->cascadeOnDelete();

            $table->foreignId('tuy_chon_id')
                ->nullable()
                ->constrained('tuy_chon')
                ->nullOnDelete();

            $table->string('ten_tuy_chon', 100);

            $table->unsignedBigInteger('gia_cong_them')
                ->default(0);

            $table->timestamps();
        });

        // 5. Lịch sử thay đổi trạng thái
        Schema::create('lich_su_trang_thai', function (Blueprint $table) {
            $table->id();

            $table->foreignId('don_hang_id')
                ->constrained('don_hang')
                ->cascadeOnDelete();

            $table->foreignId('nguoi_dung_id')
                ->nullable()
                ->constrained('nguoi_dung')
                ->nullOnDelete();

            $table->string('trang_thai_cu', 30)
                ->nullable();

            $table->string('trang_thai_moi', 30);

            $table->text('ghi_chu')->nullable();

            $table->timestamps();
        });

        // 6. Giao dịch thanh toán
        Schema::create('thanh_toan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('don_hang_id')
                ->constrained('don_hang')
                ->restrictOnDelete();

            $table->string('cong_thanh_toan', 30);

            $table->string('ma_yeu_cau', 100)
                ->nullable()
                ->unique();

            $table->string('ma_don_momo', 100)
                ->nullable()
                ->unique();

            $table->string('ma_giao_dich_momo', 100)
                ->nullable()
                ->unique();

            $table->unsignedBigInteger('so_tien');

            $table->string('trang_thai', 30)
                ->default('cho_thanh_toan');

            $table->string('ma_ket_qua', 50)
                ->nullable();

            $table->text('thong_bao')->nullable();

            $table->dateTime('thoi_gian_thanh_toan')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thanh_toan');
        Schema::dropIfExists('lich_su_trang_thai');
        Schema::dropIfExists('chi_tiet_tuy_chon');
        Schema::dropIfExists('chi_tiet_don');
        Schema::dropIfExists('don_hang');
        Schema::dropIfExists('suat_nhan');
    }
};