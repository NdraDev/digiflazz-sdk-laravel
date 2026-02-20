<?php

namespace NadrDev\Digiflazz\Models;

class Pdam
{
    public function __construct(
        public string $customerNumber,
        public string $customerName,
        public string $companyCode,
        public string $companyName,
        public int $billAmount,
        public int $adminFee,
        public int $total,
        public string $period = '',
        public string $status = 'available'
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            customerNumber: $data['customer_number'] ?? '',
            customerName: $data['customer_name'] ?? '',
            companyCode: $data['company_code'] ?? '',
            companyName: $data['company_name'] ?? '',
            billAmount: (int) ($data['bill_amount'] ?? 0),
            adminFee: (int) ($data['admin_fee'] ?? 0),
            total: (int) ($data['total'] ?? 0),
            period: $data['period'] ?? '',
            status: $data['status'] ?? 'available'
        );
    }

    public function toArray(): array
    {
        return [
            'customer_number' => $this->customerNumber,
            'customer_name' => $this->customerName,
            'company_code' => $this->companyCode,
            'company_name' => $this->companyName,
            'bill_amount' => $this->billAmount,
            'admin_fee' => $this->adminFee,
            'total' => $this->total,
            'period' => $this->period,
            'status' => $this->status,
        ];
    }
}
