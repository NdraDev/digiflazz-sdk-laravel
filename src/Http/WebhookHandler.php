<?php

namespace NadrDev\Digiflazz\Http;

use NadrDev\Digiflazz\Exceptions\ApiException;

class WebhookHandler
{
    private string $apiKey;

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function verifySignature(string $payload, string $signature): bool
    {
        $expectedSignature = hash_hmac('sha256', $payload, $this->apiKey);
        return hash_equals($expectedSignature, $signature);
    }

    public function handle(array $payload, string $signature): array
    {
        $jsonPayload = json_encode($payload);

        if (!$this->verifySignature($jsonPayload, $signature)) {
            throw new ApiException('Invalid webhook signature');
        }

        return [
            'ref_id' => $payload['ref_id'] ?? null,
            'buyer_sku_code' => $payload['buyer_sku_code'] ?? null,
            'customer_number' => $payload['customer_number'] ?? null,
            'status' => $payload['status'] ?? null,
            'message' => $payload['message'] ?? null,
            'serial_number' => $payload['serial_number'] ?? null,
            'price' => $payload['price'] ?? null,
            'created_at' => $payload['created_at'] ?? null,
        ];
    }

    public function handleFromRequest(string $content, string $signature): array
    {
        $payload = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException('Invalid JSON payload');
        }

        return $this->handle($payload, $signature);
    }
}
