<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

class ChinhSachThanhToanService
{
    public function hanThanhToan(
        CarbonImmutable $hienTai,
        CarbonImmutable $gioNhan
    ): CarbonImmutable {
        if ($gioNhan->lessThanOrEqualTo($hienTai)) {
            throw ValidationException::withMessages([
                'suat_nhan_id' => [
                    'Khung gio nhan mon da qua.'
                ]
            ]);
        }

        $soPhut = (int) config(
            'services.momo.payment_timeout_minutes',
            10
        );

        $soPhut = max(1, min(10, $soPhut));

        $han = $hienTai->addMinutes($soPhut);

        return $han->lessThan($gioNhan)
            ? $han
            : $gioNhan;
    }

    public function daHetHan(
        CarbonImmutable $hienTai,
        CarbonImmutable $han
    ): bool {
        return $hienTai->greaterThanOrEqualTo($han);
    }
}
