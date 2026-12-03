<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Bảng danh mục
        Schema::create('danh_muc', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 100)->unique();
            $table->text('mo_ta')->nullable();
            $table->unsignedInteger('thu_tu')->default(0);
            $table->boolean('hoat_dong')->default(true);
            $table->timestamps();
        });

        // 2. Bảng món ăn
        Schema::create('mon', function (Blueprint $table) {
            $table->id();

            $table->foreignId('danh_muc_id')
                ->constrained('danh_muc')
                ->restrictOnDelete();

            $table->string('ma_mon', 50)->unique();
            $table->string('ten', 150);
            $table->text('mo_ta')->nullable();
            $table->unsignedInteger('gia');
            $table->string('hinh_anh', 255)->nullable();
            $table->string('tinh_trang', 30)
                ->default('dang_ban');

            $table->timestamps();
        });

        // 3. Bảng nhóm tùy chọn
        Schema::create('nhom_tuy_chon', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 100);
            $table->text('mo_ta')->nullable();
            $table->boolean('hoat_dong')->default(true);
            $table->timestamps();
        });

        // 4. Bảng tùy chọn
        Schema::create('tuy_chon', function (Blueprint $table) {
            $table->id();

            $table->foreignId('nhom_tuy_chon_id')
                ->constrained('nhom_tuy_chon')
                ->restrictOnDelete();

            $table->string('ten', 100);
            $table->unsignedInteger('gia_them')
                ->default(0);

            $table->boolean('hoat_dong')->default(true);
            $table->unsignedInteger('thu_tu')->default(0);
            $table->timestamps();
        });

        // 5. Bảng liên kết món và nhóm tùy chọn
        Schema::create('mon_nhom_tuy_chon', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mon_id')
                ->constrained('mon')
                ->cascadeOnDelete();

            $table->foreignId('nhom_tuy_chon_id')
                ->constrained('nhom_tuy_chon')
                ->restrictOnDelete();

            $table->boolean('bat_buoc')->default(false);

            $table->unsignedInteger('so_luong_toi_thieu')
                ->default(0);

            $table->unsignedInteger('so_luong_toi_da')
                ->default(1);

            $table->unsignedInteger('thu_tu')->default(0);

            $table->unique([
                'mon_id',
                'nhom_tuy_chon_id'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mon_nhom_tuy_chon');
        Schema::dropIfExists('tuy_chon');
        Schema::dropIfExists('nhom_tuy_chon');
        Schema::dropIfExists('mon');
        Schema::dropIfExists('danh_muc');
    }
};