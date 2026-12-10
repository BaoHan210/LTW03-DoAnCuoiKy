<?php

namespace App\Services;

use InvalidArgumentException;

class MomoProtocolService
{
    private const CREATE_FIELDS = [
        'accessKey',
        'amount',
        'extraData',
        'ipnUrl',
        'orderId',
        'orderInfo',
        'partnerCode',
        'redirectUrl',
        'requestId',
        'requestType'
    ];

    public function chuoiKyYeuCau(array $data): string
    {
        $parts = [];

        foreach (self::CREATE_FIELDS as $field) {
            if (
                !array_key_exists($field, $data)
                || !is_scalar($data[$field])
                || is_bool($data[$field])
            ) {
                throw new InvalidArgumentException(
                    'Invalid field: '.$field
                );
            }

            $parts[] = $field.'='.$data[$field];
        }

        return implode('&', $parts);
    }

    public function kyYeuCauKiemThu(
        array $data,
        string $key
    ): string {
        if ($key === '') {
            throw new InvalidArgumentException(
                'Missing test key'
            );
        }

        return hash_hmac(
            'sha256',
            $this->chuoiKyYeuCau($data),
            $key
        );
    }

    public function taoDuLieuKiemThu(
        string $orderId,
        string $requestId,
        int $amount
    ): array {
        if (
            $amount <= 0
            || trim($orderId) === ''
            || trim($requestId) === ''
        ) {
            throw new InvalidArgumentException(
                'Invalid payment test data'
            );
        }

        $data = [
            'accessKey' => 'TEST_ACCESS',
            'partnerCode' => 'TEST_PARTNER',
            'requestId' => $requestId,
            'orderId' => $orderId,
            'amount' => $amount,
            'orderInfo' => 'CampusBite '.$orderId,
            'redirectUrl' => 'https://example.invalid/return',
            'ipnUrl' => 'https://example.invalid/ipn',
            'requestType' => 'captureWallet',
            'extraData' => '',
            'lang' => 'vi'
        ];

        $data['signature'] = $this->kyYeuCauKiemThu(
            $data,
            'internal-fixture-only'
        );

        unset($data['accessKey']);

        return $data;
    }

    private const IPN_FIELDS = [
        'accessKey',
        'amount',
        'extraData',
        'message',
        'orderId',
        'orderInfo',
        'orderType',
        'partnerCode',
        'payType',
        'requestId',
        'responseTime',
        'resultCode',
        'transId'
    ];

    public function chuoiKyIPN(array $data): string
    {
        $parts = [];

        foreach (self::IPN_FIELDS as $field) {
            if (
                !array_key_exists($field, $data)
                || (
                    !is_string($data[$field])
                    && !is_int($data[$field])
                )
            ) {
                throw new InvalidArgumentException(
                    'Invalid IPN field: '.$field
                );
            }

            $parts[] = $field.'='.$data[$field];
        }

        return implode('&', $parts);
    }

    public function xacMinhIPNKiemThu(
        array $data,
        string $signature
    ): bool {
        if (
            ($data['accessKey'] ?? null) !== 'TEST_ACCESS'
            || ($data['partnerCode'] ?? null) !== 'TEST_PARTNER'
            || !is_int($data['amount'] ?? null)
            || $data['amount'] <= 0
            || !is_int($data['resultCode'] ?? null)
            || !is_int($data['responseTime'] ?? null)
            || !preg_match('/^[a-f0-9]{64}$/D', $signature)
        ) {
            return false;
        }

        try {
            $raw = $this->chuoiKyIPN($data);
        } catch (InvalidArgumentException $e) {
            return false;
        }

        return hash_equals(
            hash_hmac(
                'sha256', $raw, 'internal-fixture-only'
            ),
            $signature
        );
    }

    public function chuoiKyTruyVanKiemThu(
        string $orderId,
        string $requestId
    ): string {
        if (
            trim($orderId) === ''
            || trim($requestId) === ''
        ) {
            throw new InvalidArgumentException(
                'Invalid query identifier'
            );
        }

        return 'accessKey=TEST_ACCESS'
            .'&orderId='.$orderId
            .'&partnerCode=TEST_PARTNER'
            .'&requestId='.$requestId;
    }
}
