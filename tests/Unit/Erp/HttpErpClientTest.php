<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Erp;

use B2BSuite\Erp\Client\HttpErpClient;
use B2BSuite\Erp\Exception\ErpConnectionException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

final class HttpErpClientTest extends TestCase
{
    private HttpClientInterface&MockObject $httpClient;
    private HttpErpClient $client;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(HttpClientInterface::class);
        $this->client = new HttpErpClient($this->httpClient, 'https://erp.example.com', 'api-key');
    }

    public function testExportOrderReturnsDecodedResponse(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('toArray')->willReturn(['success' => true, 'erpOrderId' => 'ERP-001']);

        $this->httpClient
            ->method('request')
            ->with('POST', 'https://erp.example.com/orders')
            ->willReturn($response);

        $result = $this->client->exportOrder('order-123', ['orderNumber' => 'SW-001']);

        $this->assertSame(['success' => true, 'erpOrderId' => 'ERP-001'], $result);
    }

    public function testExportOrderThrowsErpConnectionExceptionOnFailure(): void
    {
        $this->httpClient
            ->method('request')
            ->willThrowException(new \RuntimeException('Connection refused'));

        $this->expectException(ErpConnectionException::class);
        $this->expectExceptionMessageMatches('/Failed to export order/');

        $this->client->exportOrder('order-123', []);
    }

    public function testIsHealthyReturnsTrueForHttp200(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn(200);

        $this->httpClient
            ->method('request')
            ->with('GET', 'https://erp.example.com/health')
            ->willReturn($response);

        $this->assertTrue($this->client->isHealthy());
    }

    public function testIsHealthyReturnsFalseOnException(): void
    {
        $this->httpClient
            ->method('request')
            ->willThrowException(new \RuntimeException('Timeout'));

        $this->assertFalse($this->client->isHealthy());
    }
}
