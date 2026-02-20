<?php

namespace NadrDev\Digiflazz\Tests;

use NadrDev\Digiflazz\Http\DigiFlazzClient;
use NadrDev\Digiflazz\Http\WebhookHandler;
use NadrDev\Digiflazz\Models\Balance;
use NadrDev\Digiflazz\Models\Product;
use NadrDev\Digiflazz\Models\Transaction;
use NadrDev\Digiflazz\Models\TransactionRequest;
use NadrDev\Digiflazz\Models\PlnPrepayment;
use NadrDev\Digiflazz\Models\Pdam;
use NadrDev\Digiflazz\Exceptions\ValidationException;
use NadrDev\Digiflazz\Exceptions\ApiException;
use PHPUnit\Framework\TestCase;

class DigiFlazzClientTest extends TestCase
{
    public function test_client_can_be_instantiated(): void
    {
        $client = new DigiFlazzClient(
            username: 'test_username',
            apiKey: 'test_api_key',
            production: false
        );

        $this->assertInstanceOf(DigiFlazzClient::class, $client);
        $this->assertFalse($client->isProduction());
        $this->assertEquals('test_username', $client->getUsername());
    }

    public function test_client_production_mode(): void
    {
        $client = new DigiFlazzClient(
            username: 'test_username',
            apiKey: 'test_api_key',
            production: true
        );

        $this->assertTrue($client->isProduction());
    }

    public function test_sign_generation(): void
    {
        $client = new DigiFlazzClient(
            username: 'testuser',
            apiKey: 'testkey123',
            production: false
        );

        $expectedSign = hash('sha256', 'testuser' . 'testkey123');
        $reflection = new \ReflectionClass($client);
        $method = $reflection->getMethod('getSign');
        $method->setAccessible(true);
        $actualSign = $method->invoke($client);

        $this->assertEquals($expectedSign, $actualSign);
    }

    public function test_balance_model(): void
    {
        $balance = Balance::fromArray([
            'balance' => 1000000,
            'point' => 100,
            'currency' => 'IDR',
        ]);

        $this->assertEquals(1000000, $balance->balance);
        $this->assertEquals(100, $balance->point);
        $this->assertEquals('IDR', $balance->currency);
        $this->assertEquals('Rp 1.000.000', $balance->getBalanceInRupiah());
        $this->assertEquals('1.000.000', $balance->getBalanceFormatted());
        $this->assertEquals('Rp 1.000.000,00', $balance->getBalanceInRupiahWithSymbol());
    }

    public function test_balance_model_default_values(): void
    {
        $balance = Balance::fromArray([]);

        $this->assertEquals(0, $balance->balance);
        $this->assertEquals(0, $balance->point);
        $this->assertEquals('IDR', $balance->currency);
    }

    public function test_product_model(): void
    {
        $product = Product::fromArray([
            'sku' => 'TELKOMSEL10',
            'name' => 'Telkomsel 10.000',
            'category' => 'pulsa',
            'brand' => 'telkomsel',
            'price' => 10000,
            'price_buy' => 9500,
            'price_sell' => 10000,
            'status' => 'available',
            'buyer_sku_code' => 'TELKOMSEL10',
        ]);

        $this->assertEquals('TELKOMSEL10', $product->sku);
        $this->assertEquals('Telkomsel 10.000', $product->name);
        $this->assertEquals('pulsa', $product->category);
        $this->assertEquals(10000, $product->price);
        $this->assertEquals(9500, $product->priceBuy);
        $this->assertTrue($product->isAvailable());
        $this->assertFalse($product->isUnavailable());
    }

    public function test_product_model_unavailable(): void
    {
        $product = Product::fromArray([
            'sku' => 'TELKOMSEL10',
            'name' => 'Telkomsel 10.000',
            'status' => 'unavailable',
        ]);

        $this->assertFalse($product->isAvailable());
        $this->assertTrue($product->isUnavailable());
    }

    public function test_product_model_hidden(): void
    {
        $product = Product::fromArray([
            'sku' => 'TELKOMSEL10',
            'name' => 'Telkomsel 10.000',
            'status' => 'hidden',
        ]);

        $this->assertTrue($product->isUnavailable());
    }

    public function test_transaction_model(): void
    {
        $transaction = Transaction::fromArray([
            'ref_id' => 'ORDER-123',
            'buyer_sku_code' => 'TELKOMSEL10',
            'customer_number' => '081234567890',
            'price' => 10000,
            'status' => 'success',
            'serial_number' => '1234-5678-9012-3456',
            'message' => 'Transaksi berhasil',
        ]);

        $this->assertEquals('ORDER-123', $transaction->refId);
        $this->assertEquals('TELKOMSEL10', $transaction->buyerSkuCode);
        $this->assertEquals('081234567890', $transaction->customerNumber);
        $this->assertEquals(10000, $transaction->price);
        $this->assertTrue($transaction->isSuccess());
        $this->assertFalse($transaction->isPending());
        $this->assertFalse($transaction->isFailed());
        $this->assertFalse($transaction->isProcessing());
    }

    public function test_transaction_model_pending(): void
    {
        $transaction = Transaction::fromArray([
            'ref_id' => 'ORDER-123',
            'buyer_sku_code' => 'TELKOMSEL10',
            'customer_number' => '081234567890',
            'status' => 'pending',
        ]);

        $this->assertTrue($transaction->isPending());
    }

    public function test_transaction_model_failed(): void
    {
        $transaction = Transaction::fromArray([
            'ref_id' => 'ORDER-123',
            'buyer_sku_code' => 'TELKOMSEL10',
            'customer_number' => '081234567890',
            'status' => 'failed',
            'message' => 'Saldo tidak cukup',
        ]);

        $this->assertTrue($transaction->isFailed());
        $this->assertEquals('Saldo tidak cukup', $transaction->message);
    }

    public function test_transaction_model_processing(): void
    {
        $transaction = Transaction::fromArray([
            'ref_id' => 'ORDER-123',
            'buyer_sku_code' => 'TELKOMSEL10',
            'customer_number' => '081234567890',
            'status' => 'processing',
        ]);

        $this->assertTrue($transaction->isProcessing());
    }

    public function test_transaction_request_creation(): void
    {
        $request = TransactionRequest::create('TELKOMSEL10', '081234567890');

        $this->assertEquals('TELKOMSEL10', $request->getBuyerSkuCode());
        $this->assertEquals('081234567890', $request->getCustomerNumber());
    }

    public function test_transaction_request_with_ref_id(): void
    {
        $request = TransactionRequest::create('TELKOMSEL10', '081234567890')
            ->setRefId('ORDER-123');

        $this->assertEquals('ORDER-123', $request->getRefId());
    }

    public function test_transaction_request_with_extra_data(): void
    {
        $request = TransactionRequest::create('TELKOMSEL10', '081234567890')
            ->setExtraData('catatan tambahan');

        $this->assertEquals('catatan tambahan', $request->getExtraData());
    }

    public function test_transaction_request_to_array(): void
    {
        $request = TransactionRequest::create('TELKOMSEL10', '081234567890')
            ->setRefId('ORDER-123')
            ->setExtraData('extra');

        $array = $request->toArray();

        $this->assertEquals('TELKOMSEL10', $array['buyer_sku_code']);
        $this->assertEquals('081234567890', $array['customer_number']);
        $this->assertEquals('ORDER-123', $array['ref_id']);
        $this->assertEquals('extra', $array['extra_data']);
    }

    public function test_transaction_request_validation_empty_sku(): void
    {
        $this->expectException(ValidationException::class);

        $request = new TransactionRequest('', '081234567890');
        $request->toArray();
    }

    public function test_transaction_request_validation_empty_customer_number(): void
    {
        $this->expectException(ValidationException::class);

        $request = new TransactionRequest('TELKOMSEL10', '');
        $request->toArray();
    }

    public function test_webhook_handler_signature_verification(): void
    {
        $handler = new WebhookHandler('test_secret_key');

        $payload = ['ref_id' => 'ORDER-123', 'status' => 'success'];
        $jsonPayload = json_encode($payload);
        $signature = hash_hmac('sha256', $jsonPayload, 'test_secret_key');

        $this->assertTrue($handler->verifySignature($jsonPayload, $signature));
    }

    public function test_webhook_handler_invalid_signature(): void
    {
        $handler = new WebhookHandler('test_secret_key');

        $payload = ['ref_id' => 'ORDER-123', 'status' => 'success'];
        $jsonPayload = json_encode($payload);
        $invalidSignature = 'invalid_signature';

        $this->assertFalse($handler->verifySignature($jsonPayload, $invalidSignature));
    }

    public function test_webhook_handler_handle(): void
    {
        $handler = new WebhookHandler('test_secret_key');

        $payload = [
            'ref_id' => 'ORDER-123',
            'buyer_sku_code' => 'TELKOMSEL10',
            'customer_number' => '081234567890',
            'status' => 'success',
            'message' => 'Transaksi berhasil',
            'serial_number' => '1234-5678-9012-3456',
            'price' => 10000,
        ];

        $jsonPayload = json_encode($payload);
        $signature = hash_hmac('sha256', $jsonPayload, 'test_secret_key');

        $result = $handler->handle($payload, $signature);

        $this->assertEquals('ORDER-123', $result['ref_id']);
        $this->assertEquals('success', $result['status']);
    }

    public function test_webhook_handler_invalid_signature_throws_exception(): void
    {
        $this->expectException(ApiException::class);

        $handler = new WebhookHandler('test_secret_key');

        $payload = ['ref_id' => 'ORDER-123'];
        $handler->handle($payload, 'invalid_signature');
    }

    public function test_webhook_handler_invalid_json(): void
    {
        $this->expectException(ApiException::class);

        $handler = new WebhookHandler('test_secret_key');
        $handler->handleFromRequest('invalid json', 'signature');
    }

    public function test_pln_prepayment_model(): void
    {
        $pln = PlnPrepayment::fromArray([
            'meter_number' => '123456789012',
            'customer_name' => 'John Doe',
            'segment_power' => '900VA',
            'nominal' => 20000,
            'admin_fee' => 1500,
            'total' => 21500,
        ]);

        $this->assertEquals('123456789012', $pln->meterNumber);
        $this->assertEquals('John Doe', $pln->customerName);
        $this->assertEquals('900VA', $pln->segmentPower);
        $this->assertEquals(20000, $pln->nominal);
        $this->assertEquals(21500, $pln->total);
    }

    public function test_pdam_model(): void
    {
        $pdam = Pdam::fromArray([
            'customer_number' => '123456789012',
            'customer_name' => 'Jane Doe',
            'company_code' => 'PDAM_JKT',
            'company_name' => 'PDAM Jakarta',
            'bill_amount' => 50000,
            'admin_fee' => 2500,
            'total' => 52500,
            'period' => '2024-01',
        ]);

        $this->assertEquals('123456789012', $pdam->customerNumber);
        $this->assertEquals('Jane Doe', $pdam->customerName);
        $this->assertEquals('PDAM_JKT', $pdam->companyCode);
        $this->assertEquals(50000, $pdam->billAmount);
        $this->assertEquals(52500, $pdam->total);
    }

    public function test_models_to_array(): void
    {
        $balance = Balance::fromArray(['balance' => 1000000]);
        $this->assertIsArray($balance->toArray());
        $this->assertArrayHasKey('balance', $balance->toArray());

        $product = Product::fromArray(['sku' => 'TEST', 'name' => 'Test Product']);
        $this->assertIsArray($product->toArray());
        $this->assertArrayHasKey('sku', $product->toArray());

        $transaction = Transaction::fromArray([
            'ref_id' => 'ORDER-123',
            'buyer_sku_code' => 'TEST',
            'customer_number' => '081234567890',
            'status' => 'success',
        ]);
        $this->assertIsArray($transaction->toArray());
        $this->assertArrayHasKey('ref_id', $transaction->toArray());
    }
}
