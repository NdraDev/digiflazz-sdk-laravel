<?php

namespace NadrDev\Digiflazz\Models;

class Product
{
    public function __construct(
        public string $sku,
        public string $name,
        public ?string $category = null,
        public ?string $brand = null,
        public int $price = 0,
        public int $priceBuy = 0,
        public int $priceSell = 0,
        public string $status = 'available',
        public ?string $description = null,
        public ?string $buyerSkuCode = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            sku: $data['sku'] ?? $data['code'] ?? '',
            name: $data['name'] ?? '',
            category: $data['category'] ?? null,
            brand: $data['brand'] ?? null,
            price: (int) ($data['price'] ?? 0),
            priceBuy: (int) ($data['price_buy'] ?? $data['buy_price'] ?? 0),
            priceSell: (int) ($data['price_sell'] ?? $data['sell_price'] ?? 0),
            status: $data['status'] ?? 'available',
            description: $data['description'] ?? null,
            buyerSkuCode: $data['buyer_sku_code'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'sku' => $this->sku,
            'name' => $this->name,
            'category' => $this->category,
            'brand' => $this->brand,
            'price' => $this->price,
            'price_buy' => $this->priceBuy,
            'price_sell' => $this->priceSell,
            'status' => $this->status,
            'description' => $this->description,
            'buyer_sku_code' => $this->buyerSkuCode,
        ];
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isUnavailable(): bool
    {
        return $this->status === 'unavailable' || $this->status === 'hidden';
    }
}
