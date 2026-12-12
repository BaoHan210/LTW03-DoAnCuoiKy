<?php

namespace App\Services;

use App\Models\DonHang;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;

class MaNhanMonService
{
    public function taoMa(DonHang $don): string
    {
        $noiDung = 'CB1.' . $don->id;

        $chuKy = hash_hmac(
            'sha256',
            $noiDung,
            config('app.key')
        );

        return $noiDung . '.' . $chuKy;
    }

    public function xacMinhMa(string $ma, DonHang $don): bool
    {
        return hash_equals(
            $this->taoMa($don),
            $ma
        );
    }

    public function taoAnhQr(DonHang $don): string
    {
        $qrCode = QrCode::create($this->taoMa($don))
            ->setSize(300)
            ->setMargin(15);

        $writer = new SvgWriter();

        return $writer->write($qrCode)->getString();
    }
}
