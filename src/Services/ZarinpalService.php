<?php

namespace AbolfazlAhmadi\LaravelZarinpal\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ZarinpalService
{
    public function request(
        int $amount,
        string $description,
        string $callback,
        ?string $mobile = null,
        ?string $email = null,
    ): array {
        $response = $this->client()->post(
            config('zarinpal.base_url') . '/request.json',
            [
                'merchant_id' => config('zarinpal.merchant_id'),
                'amount' => $this->normalizeAmount($amount),
                'callback_url' => $callback,
                'description' => $description,
                'metadata' => array_filter([
                    'mobile' => $mobile,
                    'email' => $email,
                ]),
            ]
        );

        $response->throw();

        $result = $response->json();

        if (($result['data']['code'] ?? null) !== 100) {
            throw new RuntimeException(
                $result['errors']['message']
                ?? 'Unable to create payment.'
            );
        }

        return [
            'authority' => $result['data']['authority'],
            'url' => $this->paymentUrl($result['data']['authority']),
            'fee' => $result['data']['fee_type'] ?? null,
            'fee_amount' => $result['data']['fee'] ?? null,
        ];
    }

    public function verify(
        string $authority,
        int $amount,
    ): array {
        $response = $this->client()->post(
            config('zarinpal.base_url') . '/verify.json',
            [
                'merchant_id' => config('zarinpal.merchant_id'),
                'authority' => $authority,
                'amount' => $this->normalizeAmount($amount),
            ]
        );

        $response->throw();

        $result = $response->json();

        if (! in_array($result['data']['code'] ?? 0, [100, 101], true)) {
            throw new RuntimeException(
                $result['errors']['message']
                ?? 'Payment verification failed.'
            );
        }

        return [
            'ref_id' => $result['data']['ref_id'],
            'card_pan' => $result['data']['card_pan'] ?? null,
            'fee' => $result['data']['fee'] ?? null,
            'fee_type' => $result['data']['fee_type'] ?? null,
        ];
    }

    protected function client(): PendingRequest
    {
        return Http::acceptJson()
            ->timeout(15)
            ->retry(2, 300);
    }

    protected function paymentUrl(string $authority): string
    {
        $host = config('zarinpal.sandbox')
            ? 'https://sandbox.zarinpal.com'
            : 'https://payment.zarinpal.com';

        return "{$host}/pg/StartPay/{$authority}";
    }

    protected function normalizeAmount(int $amount): int
    {
        return config('zarinpal.currency') === 'IRR'
            ? $amount
            : $amount * 10;
    }
}