<?php

namespace NadrDev\Digiflazz\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransactionStatusChanged
{
    use Dispatchable, SerializesModels;

    public array $transaction;

    public function __construct(array $transaction)
    {
        $this->transaction = $transaction;
    }
}
