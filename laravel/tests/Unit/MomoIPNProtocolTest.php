<?php

namespace Tests\Unit;

use App\Services\MomoProtocolService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MomoIPNProtocolTest extends TestCase
{
    private function data(): array
    {
        return [
            'accessKey' => 'TEST_ACCESS',
            'amount' => 60000,
            'extraData' => '',
            'message' => 'Internal test',
            'orderId' => 'CB-TEST-01',
            'orderInfo' => 'CampusBite test',
            'orderType' => 'momo_wallet',
            'partnerCode' => 'TEST_PARTNER',
            'payType' => 'qr',
            'requestId' => 'REQ-01',
            'responseTime' => 1796940000000,
            'resultCode' => 0,
            'transId' => 123456789
        ];
    }

    private function sign(array $data): string
    {
        return hash_hmac(
            'sha256',
            (new MomoProtocolService())->chuoiKyIPN($data),
            'internal-fixture-only'
        );
    }

    public function test_ipn_hop_le(): void
    {
        $data = $this->data();

        $this->assertTrue(
            (new MomoProtocolService())
                ->xacMinhIPNKiemThu($data, $this->sign($data))
        );
    }

    public function test_ipn_thay_doi_so_tien(): void
    {
        $data = $this->data();
        $signature = $this->sign($data);

        $data['amount'] = 1000;

        $this->assertFalse(
            (new MomoProtocolService())
                ->xacMinhIPNKiemThu($data, $signature)
        );
    }

    public function test_ipn_sai_partner(): void
    {
        $data = $this->data();
        $data['partnerCode'] = 'OTHER_PARTNER';

        $this->assertFalse(
            (new MomoProtocolService())
                ->xacMinhIPNKiemThu($data, $this->sign($data))
        );
    }

    public function test_ipn_thieu_truong(): void
    {
        $data = $this->data();
        $signature = $this->sign($data);

        unset($data['requestId']);

        $this->assertFalse(
            (new MomoProtocolService())
                ->xacMinhIPNKiemThu($data, $signature)
        );
    }

    public function test_ipn_sai_chu_ky(): void
    {
        $this->assertFalse(
            (new MomoProtocolService())
                ->xacMinhIPNKiemThu(
                    $this->data(),
                    str_repeat('0', 64)
                )
        );
    }

    public function test_ipn_dao_thu_tu_truong(): void
    {
        $service = new MomoProtocolService();
        $data = $this->data();

        $this->assertSame(
            $service->chuoiKyIPN($data),
            $service->chuoiKyIPN(
                array_reverse($data, true)
            )
        );
    }

    public function test_ipn_khong_dung_kieu_tien(): void
    {
        $data = $this->data();
        $data['amount'] = '60000';

        $this->assertFalse(
            (new MomoProtocolService())
                ->xacMinhIPNKiemThu($data, $this->sign($data))
        );
    }

    public function test_chuoi_ky_truy_van(): void
    {
        $this->assertSame(
            'accessKey=TEST_ACCESS'
            .'&orderId=CB-01'
            .'&partnerCode=TEST_PARTNER'
            .'&requestId=REQ-01',

            (new MomoProtocolService())
                ->chuoiKyTruyVanKiemThu('CB-01', 'REQ-01')
        );
    }

    public function test_truy_van_thieu_ma_don(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        (new MomoProtocolService())
            ->chuoiKyTruyVanKiemThu('', 'REQ-01');
    }
}
