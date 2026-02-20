<?php

namespace NadrDev\Digiflazz\Models;

class Transaction
{
    public function __construct(
        public string $refId,
        public string $buyerSkuCode,
        public string $customerNumber,
        public int $price,
        public string $status,
        public ?string $message = null,
        public ?string $serialNumber = null,
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
        public ?string $buyerCode = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            refId: $data['ref_id'] ?? '',
            buyerSkuCode: $data['buyer_sku_code'] ?? '',
            customerNumber: $data['customer_number'] ?? '',
            price: (int) ($data['price'] ?? 0),
            status: $data['status'] ?? 'pending',
            message: $data['message'] ?? null,
            serialNumber: $data['serial_number'] ?? null,
            createdAt: $data['created_at'] ?? null,
            updatedAt: $data['updated_at'] ?? null,
            buyerCode: $data['buyer_code'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'ref_id' => $this->refId,
            'buyer_sku_code' => $this->buyerSkuCode,
            'customer_number' => $this->customerNumber,
            'price' => $this->price,
            'status' => $this->status,
            'message' => $this->message,
            'serial_number' => $this->serialNumber,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'buyer_code' => $this->buyerCode,
        ];
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }
}
