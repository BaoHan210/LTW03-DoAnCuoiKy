<?php

namespace Tests\Unit;

use App\Models\DonHang;
use App\Models\ThanhToan;
use App\Services\XacMinhThanhToanService;
use PHPUnit\Framework\TestCase;

class XacMinhThanhToanTest extends TestCase
{
    private function service(): XacMinhThanhToanService
    {
        return new XacMinhThanhToanService();
    }

    public function test_chu_ky_hop_le(): void
    {
        $data = 'test-payment-60000';
        $key = 'unit-test-only';
        $sign = hash_hmac('sha256', $data, $key);

        $this->assertTrue(
            $this->service()->xacMinhChuKy(
                $data, $sign, $key
            )
        );
    }

    public function test_du_lieu_bi_thay_doi(): void
    {
        $key = 'unit-test-only';
        $sign = hash_hmac('sha256', 'test-60000', $key);

        $this->assertFalse(
            $this->service()->xacMinhChuKy(
                'test-1000', $sign, $key
            )
        );
    }

    public function test_sai_khoa(): void
    {
        $sign = hash_hmac(
            'sha256', 'test-data', 'test-key-a'
        );

        $this->assertFalse(
            $this->service()->xacMinhChuKy(
                'test-data', $sign, 'test-key-b'
            )
        );
    }

    public function test_thieu_khoa(): void
    {
        $this->assertFalse(
            $this->service()->xacMinhChuKy(
                'test-data', str_repeat('a', 64), ''
            )
        );
    }

    public function test_chu_ky_sai_dinh_dang(): void
    {
        $this->assertFalse(
            $this->service()->xacMinhChuKy(
                'test-data', 'invalid', 'test-key'
            )
        );
    }
}
