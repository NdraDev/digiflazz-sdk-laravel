<?php

namespace NadrDev\Digiflazz\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array getPriceList(?string $category = null)
 * @method static array getProductBySku(string $sku)
 * @method static array createTransaction(array $transactionData)
 * @method static array getTransactionStatus(string $refId)
 * @method static array getTransactionHistory(?string $startDate = null, ?string $endDate = null, ?string $status = null, ?string $buyerSkuCode = null, int $page = 1, int $limit = 20)
 * @method static array getBalance()
 * @method static array checkPlnPrepayment(string $meterNumber)
 * @method static array checkPlnPostpayment(string $customerNumber)
 * @method static array checkPdam(string $customerNumber, string $companyCode)
 * @method static array checkBpjs(string $customerNumber)
 * @method static array checkCreditCard(string $cardNumber, string $bankCode)
 * @method static array testCallback(string $url)
 *
 * @see \NadrDev\Digiflazz\Http\DigiFlazzClient
 */
class Digiflazz extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \NadrDev\Digiflazz\Http\DigiFlazzClient::class;
    }
}
