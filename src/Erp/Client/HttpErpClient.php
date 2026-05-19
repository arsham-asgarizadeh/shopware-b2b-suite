<?php

declare(strict_types=1);

namespace B2BSuite\Erp\Client;

use B2BSuite\Erp\Exception\ErpConnectionException;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class HttpErpClient implements ErpClientInterface
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $baseUrl,
        private readonly string $apiKey,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function exportOrder(string $orderId, array $payload): array
    {
        try {
            $response = $this->httpClient->request('POST', $this->baseUrl . '/orders', [
                'headers' => [
                    'X-Api-Key' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => array_merge(['orderId' => $orderId], $payload),
            ]);

            return $response->toArray();
        } catch (\Throwable $e) {
            throw new ErpConnectionException(
                sprintf('Failed to export order "%s" to ERP: %s', $orderId, $e->getMessage()),
                0,
                $e,
            );
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function fetchInventoryUpdates(\DateTimeImmutable $since): array
    {
        try {
            $response = $this->httpClient->request('GET', $this->baseUrl . '/inventory', [
                'headers' => ['X-Api-Key' => $this->apiKey],
                'query' => ['since' => $since->format(\DateTimeInterface::ATOM)],
            ]);

            /** @var list<array<string, mixed>> $data */
            $data = $response->toArray();

            return $data;
        } catch (\Throwable $e) {
            throw new ErpConnectionException(
                sprintf('Failed to fetch inventory updates from ERP: %s', $e->getMessage()),
                0,
                $e,
            );
        }
    }

    public function isHealthy(): bool
    {
        try {
            $response = $this->httpClient->request('GET', $this->baseUrl . '/health', [
                'headers' => ['X-Api-Key' => $this->apiKey],
            ]);

            return $response->getStatusCode() === 200;
        } catch (\Throwable) {
            return false;
        }
    }
}
