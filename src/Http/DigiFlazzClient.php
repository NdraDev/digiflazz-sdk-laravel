<?php

namespace NadrDev\Digiflazz\Http;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\GuzzleException;
use NadrDev\Digiflazz\Exceptions\ApiException;
use NadrDev\Digiflazz\Exceptions\ConnectionException;

class DigiFlazzClient
{
    protected string $baseUrl;
    protected string $username;
    protected string $apiKey;
    protected bool $production;
    protected HttpClient $httpClient;

    public function __construct(
        string $username,
        string $apiKey,
        bool $production = false,
        ?HttpClient $httpClient = null
    ) {
        $this->username = $username;
        $this->apiKey = $apiKey;
        $this->production = $production;
        $this->baseUrl = $production
            ? 'https://api.digiflazz.com/v1'
            : 'https://api.digiflazz.com/v1';

        $this->httpClient = $httpClient ?? new HttpClient([
            'base_uri' => $this->baseUrl,
            'timeout' => 30.0,
            'connect_timeout' => 10.0,
        ]);
    }

    protected function getSign(): string
    {
        return hash('sha256', $this->username . $this->apiKey);
    }

    protected function getBaseParams(): array
    {
        return [
            'username' => $this->username,
            'sign' => $this->getSign(),
        ];
    }

    public function request(string $method, string $endpoint, array $data = []): array
    {
        try {
            $options = [
                'json' => array_merge($this->getBaseParams(), $data),
            ];

            $response = $this->httpClient->request($method, $endpoint, $options);
            $body = (string) $response->getBody();
            $result = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new ApiException('Invalid JSON response from API');
            }

            return $result;
        } catch (GuzzleException $e) {
            throw new ConnectionException(
                'API connection failed: ' . $e->getMessage(),
                $e->getCode(),
                $e
            );
        }
    }

    public function getPriceList(?string $category = null): array
    {
        $data = [];
        if ($category !== null) {
            $data['category'] = $category;
        }

        return $this->request('POST', '/price', $data);
    }

    public function getProductBySku(string $sku): array
    {
        $response = $this->getPriceList();
        
        if (isset($response['data']) && is_array($response['data'])) {
            foreach ($response['data'] as $product) {
                if (($product['sku'] ?? '') === $sku || ($product['buyer_sku_code'] ?? '') === $sku) {
                    return $product;
                }
            }
        }

        return [];
    }

    public function createTransaction(array $transactionData): array
    {
        return $this->request('POST', '/transaction', $transactionData);
    }

    public function getTransactionStatus(string $refId): array
    {
        return $this->request('POST', '/status', ['ref_id' => $refId]);
    }

    public function getTransactionHistory(
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $status = null,
        ?string $buyerSkuCode = null,
        int $page = 1,
        int $limit = 20
    ): array {
        $data = [
            'page' => $page,
            'limit' => $limit,
        ];

        if ($startDate !== null) {
            $data['start_date'] = $startDate;
        }

        if ($endDate !== null) {
            $data['end_date'] = $endDate;
        }

        if ($status !== null) {
            $data['status'] = $status;
        }

        if ($buyerSkuCode !== null) {
            $data['buyer_sku_code'] = $buyerSkuCode;
        }

        return $this->request('POST', '/transactions', $data);
    }

    public function getBalance(): array
    {
        return $this->request('POST', '/balance');
    }

    public function checkPlnPrepayment(string $meterNumber): array
    {
        return $this->request('POST', '/check-pln', [
            'meter_number' => $meterNumber,
        ]);
    }

    public function checkPlnPostpayment(string $customerNumber): array
    {
        return $this->request('POST', '/check-pln-post', [
            'customer_number' => $customerNumber,
        ]);
    }

    public function checkPdam(string $customerNumber, string $companyCode): array
    {
        return $this->request('POST', '/check-pdam', [
            'customer_number' => $customerNumber,
            'company_code' => $companyCode,
        ]);
    }

    public function checkBpjs(string $customerNumber): array
    {
        return $this->request('POST', '/check-bpjs', [
            'customer_number' => $customerNumber,
        ]);
    }

    public function checkCreditCard(string $cardNumber, string $bankCode): array
    {
        return $this->request('POST', '/check-cc', [
            'card_number' => $cardNumber,
            'bank_code' => $bankCode,
        ]);
    }

    public function testCallback(string $url): array
    {
        return $this->request('POST', '/test-callback', [
            'url' => $url,
        ]);
    }

    public function isProduction(): bool
    {
        return $this->production;
    }

    public function getUsername(): string
    {
        return $this->username;
    }
}
