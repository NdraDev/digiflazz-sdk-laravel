<?php

namespace NadrDev\Digiflazz\Models;

class Balance
{
    public function __construct(
        public int $balance,
        public int $point = 0,
        public string $currency = 'IDR'
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            balance: (int) ($data['balance'] ?? 0),
            point: (int) ($data['point'] ?? 0),
            currency: $data['currency'] ?? 'IDR'
        );
    }

    public function toArray(): array
    {
        return [
            'balance' => $this->balance,
            'point' => $this->point,
            'currency' => $this->currency,
        ];
    }

    public function getBalanceFormatted(): string
    {
        return number_format($this->balance, 0, ',', '.');
    }

    public function getBalanceInRupiah(): string
    {
        return 'Rp ' . $this->getBalanceFormatted();
    }

    public function getBalanceInRupiahWithSymbol(): string
    {
        return 'Rp ' . $this->getBalanceFormatted() . ',00';
    }
}
