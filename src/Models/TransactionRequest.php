<?php

namespace NadrDev\Digiflazz\Models;

use NadrDev\Digiflazz\Exceptions\ValidationException;

class TransactionRequest
{
    private string $buyerSkuCode;
    private string $customerNumber;
    private ?string $refId = null;
    private ?string $extraData = null;

    public function __construct(string $buyerSkuCode, string $customerNumber)
    {
        $this->buyerSkuCode = $buyerSkuCode;
        $this->customerNumber = $customerNumber;
    }

    public static function create(string $buyerSkuCode, string $customerNumber): self
    {
        return new self($buyerSkuCode, $customerNumber);
    }

    public function setRefId(string $refId): self
    {
        $this->refId = $refId;
        return $this;
    }

    public function setExtraData(string $extraData): self
    {
        $this->extraData = $extraData;
        return $this;
    }

    public function getBuyerSkuCode(): string
    {
        return $this->buyerSkuCode;
    }

    public function getCustomerNumber(): string
    {
        return $this->customerNumber;
    }

    public function getRefId(): ?string
    {
        return $this->refId;
    }

    public function getExtraData(): ?string
    {
        return $this->extraData;
    }

    public function validate(): void
    {
        $errors = [];

        if (empty($this->buyerSkuCode)) {
            $errors['buyer_sku_code'] = 'Buyer SKU code is required';
        }

        if (empty($this->customerNumber)) {
            $errors['customer_number'] = 'Customer number is required';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors, 'Transaction validation failed');
        }
    }

    public function toArray(): array
    {
        $this->validate();

        $data = [
            'buyer_sku_code' => $this->buyerSkuCode,
            'customer_number' => $this->customerNumber,
        ];

        if ($this->refId !== null) {
            $data['ref_id'] = $this->refId;
        }

        if ($this->extraData !== null) {
            $data['extra_data'] = $this->extraData;
        }

        return $data;
    }
}
