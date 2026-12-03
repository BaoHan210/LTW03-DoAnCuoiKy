<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vai_tro', function (Blueprint $table) {
            $table->id();

            $table->string('ma_vai_tro', 50)->unique();

            $table->string('ten_vai_tro', 100);

            $table->timestamps();
        });

        Schema::create('nguoi_dung', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vai_tro_id')
                ->constrained('vai_tro')
                ->restrictOnDelete();

            $table->string('ho_ten', 100);

            $table->string('email', 150)->unique();

            $table->string('so_dien_thoai', 15);

            $table->string('mat_khau', 255);

            $table->string('trang_thai', 30)
                ->default('hoat_dong');

            $table->rememberToken();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nguoi_dung');

        Schema::dropIfExists('vai_tro');
    }
};