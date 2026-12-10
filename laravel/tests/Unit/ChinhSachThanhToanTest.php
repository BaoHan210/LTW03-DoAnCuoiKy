<?php

namespace Tests\Unit;

use App\Services\ChinhSachThanhToanService;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ChinhSachThanhToanTest extends TestCase
{
    private function hienTai(): CarbonImmutable
    {
        return CarbonImmutable::parse(
            '2026-12-11 10:00:00',
            'Asia/Ho_Chi_Minh'
        );
    }

    public function test_han_thanh_toan_10_phut(): void
    {
        config(['services.momo.payment_timeout_minutes' => 10]);

        $now = $this->hienTai();

        $han = app(ChinhSachThanhToanService::class)
            ->hanThanhToan($now, $now->addHour());

        $this->assertTrue($han->equalTo($now->addMinutes(10)));
    }

    public function test_han_khong_vuot_gio_nhan(): void
    {
        config(['services.momo.payment_timeout_minutes' => 10]);

        $now = $this->hienTai();

        $han = app(ChinhSachThanhToanService::class)
            ->hanThanhToan($now, $now->addMinutes(5));

        $this->assertTrue($han->equalTo($now->addMinutes(5)));
    }

    public function test_tu_choi_khung_gio_da_qua(): void
    {
        $now = $this->hienTai();

        $this->expectException(ValidationException::class);

        app(ChinhSachThanhToanService::class)
            ->hanThanhToan($now, $now->subMinute());
    }

    public function test_chua_het_han(): void
    {
        $now = $this->hienTai();

        $this->assertFalse(
            app(ChinhSachThanhToanService::class)
                ->daHetHan($now, $now->addMinute())
        );
    }

    public function test_dung_thoi_diem_het_han(): void
    {
        $now = $this->hienTai();

        $this->assertTrue(
            app(ChinhSachThanhToanService::class)
                ->daHetHan($now, $now)
        );
    }

    public function test_da_qua_han(): void
    {
        $now = $this->hienTai();

        $this->assertTrue(
            app(ChinhSachThanhToanService::class)
                ->daHetHan($now, $now->subMinute())
        );
    }
}
