<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MidtransService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.midtrans.server_key'))
            && !empty(config('services.midtrans.client_key'));
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function statusApiUrl(string $orderId): string
    {
        $base = $this->isProduction()
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/';

        return $base . rawurlencode($orderId) . '/status';
    }

    private function authHeader(): string
    {
        return 'Basic ' . base64_encode((string) config('services.midtrans.server_key') . ':');
    }

    public function createSnapToken(array $payload): array
    {
        $response = Http::withHeaders([
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'Authorization' => $this->authHeader(),
        ])->timeout(20)->post($this->snapApiUrl(), $payload);

        if (!$response->successful()) {
            return [
                'ok'      => false,
                'status'  => $response->status(),
                'message' => $response->json('error_messages.0') ?? 'Gagal membuat transaksi pembayaran Midtrans.',
                'body'    => $response->json(),
            ];
        }

        return [
            'ok'         => true,
            'snap_token' => $response->json('token'),
            'redirect'   => $response->json('redirect_url'),
        ];
    }

    public function fetchTransactionStatus(string $orderId): array
    {
        $response = Http::withHeaders([
            'Accept'        => 'application/json',
            'Authorization' => $this->authHeader(),
        ])->timeout(20)->get($this->statusApiUrl($orderId));

        if (!$response->successful()) {
            return [
                'ok'      => false,
                'status'  => $response->status(),
                'message' => $response->json('status_message') ?? 'Gagal memeriksa status pembayaran Midtrans.',
            ];
        }

        return [
            'ok'   => true,
            'data' => $response->json(),
        ];
    }

    public function verifySignature(string $orderId, string $statusCode, string $grossAmountString, string $signatureKey): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmountString . $serverKey);

        return hash_equals($expected, $signatureKey);
    }
}
