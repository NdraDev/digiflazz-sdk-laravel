<?php

namespace NadrDev\Digiflazz\Models;

class PlnPrepayment
{
    public function __construct(
        public string $meterNumber,
        public string $customerName,
        public string $segmentPower,
        public int $nominal,
        public int $adminFee,
        public int $total,
        public string $status = 'available'
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            meterNumber: $data['meter_number'] ?? $data['no_meter'] ?? '',
            customerName: $data['customer_name'] ?? $data['nama_pelanggan'] ?? '',
            segmentPower: $data['segment_power'] ?? $data['daya'] ?? '',
            nominal: (int) ($data['nominal'] ?? 0),
            adminFee: (int) ($data['admin_fee'] ?? 0),
            total: (int) ($data['total'] ?? 0),
            status: $data['status'] ?? 'available'
        );
    }

    public function toArray(): array
    {
        return [
            'meter_number' => $this->meterNumber,
            'customer_name' => $this->customerName,
            'segment_power' => $this->segmentPower,
            'nominal' => $this->nominal,
            'admin_fee' => $this->adminFee,
            'total' => $this->total,
            'status' => $this->status,
        ];
    }
}
