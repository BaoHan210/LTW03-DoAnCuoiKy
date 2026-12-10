<?php

namespace Tests\Unit;

use App\Services\MomoProtocolService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MomoProtocolTest extends TestCase
{
    public function test_du_lieu_yeu_cau(): void
    {
        $service = new MomoProtocolService();

        $data = $service->taoDuLieuKiemThu(
            'CB-TEST-01', 'REQ-01', 60000
        );

        $this->assertSame(60000, $data['amount']);
        $this->assertSame('CB-TEST-01', $data['orderId']);
        $this->assertSame('REQ-01', $data['requestId']);
        $this->assertSame(
            'captureWallet', $data['requestType']
        );

        $this->assertArrayNotHasKey('accessKey', $data);
        $this->assertArrayNotHasKey('secretKey', $data);
        $this->assertSame(64, strlen($data['signature']));
    }

    public function test_thu_tu_chuoi_ky(): void
    {
        $service = new MomoProtocolService();

        $data = $service->taoDuLieuKiemThu(
            'CB-01', 'REQ-01', 60000
        );

        $data['accessKey'] = 'TEST_ACCESS';

        $expected =
            'accessKey=TEST_ACCESS'
            .'&amount=60000'
            .'&extraData='
            .'&ipnUrl=https://example.invalid/ipn'
            .'&orderId=CB-01'
            .'&orderInfo=CampusBite CB-01'
            .'&partnerCode=TEST_PARTNER'
            .'&redirectUrl=https://example.invalid/return'
            .'&requestId=REQ-01'
            .'&requestType=captureWallet';

        $this->assertSame(
            $expected,
            $service->chuoiKyYeuCau($data)
        );

        $this->assertSame(
            $expected,
            $service->chuoiKyYeuCau(
                array_reverse($data, true)
            )
        );
    }

    public function test_thay_doi_so_tien_doi_chu_ky(): void
    {
        $service = new MomoProtocolService();

        $a = $service->taoDuLieuKiemThu(
            'CB-01', 'REQ-01', 60000
        );

        $b = $service->taoDuLieuKiemThu(
            'CB-01', 'REQ-01', 1000
        );

        $this->assertNotSame(
            $a['signature'], $b['signature']
        );
    }

    public function test_cung_du_lieu_cung_chu_ky(): void
    {
        $service = new MomoProtocolService();

        $a = $service->taoDuLieuKiemThu(
            'CB-01', 'REQ-01', 60000
        );

        $b = $service->taoDuLieuKiemThu(
            'CB-01', 'REQ-01', 60000
        );

        $this->assertSame(
            $a['signature'], $b['signature']
        );
    }

    public function test_tu_choi_so_tien_khong_hop_le(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        (new MomoProtocolService())
            ->taoDuLieuKiemThu('CB-01', 'REQ-01', 0);
    }

    public function test_tu_choi_thieu_truong(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        (new MomoProtocolService())
            ->chuoiKyYeuCau(['amount' => 60000]);
    }

    public function test_tu_choi_khoa_rong(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        (new MomoProtocolService())
            ->kyYeuCauKiemThu([], '');
    }
}
